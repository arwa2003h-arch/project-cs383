<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $extra = []): array
    {
        return array_merge([
            'name'                  => 'Norah',
            'email'                 => 'norah@example.com',
            'phone'                 => '0500000000',
            'password'              => 'secret1234',
            'password_confirmation' => 'secret1234',
        ], $extra);
    }

    public function test_register_creates_a_customer_and_returns_a_token(): void
    {
        $response = $this->postJson('/api/register', $this->validData());

        $response->assertStatus(201)
            ->assertJsonPath('user.email', 'norah@example.com')
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', ['email' => 'norah@example.com']);
        $this->assertNotNull(JwtService::decode($response->json('token')));
    }

    public function test_register_cannot_make_yourself_admin(): void
    {
        $response = $this->postJson('/api/register', $this->validData(['role' => 'admin']));

        $response->assertStatus(201)->assertJsonPath('user.role', 'customer');
    }

    public function test_register_checks_the_data(): void
    {
        User::factory()->create(['email' => 'norah@example.com']);

        $this->postJson('/api/register', $this->validData())->assertStatus(422);        // email taken
        $this->postJson('/api/register', $this->validData([
            'email' => 'new@example.com',
            'password_confirmation' => 'different',
        ]))->assertStatus(422);                                                        // passwords differ
        $this->postJson('/api/register', [])->assertStatus(422);                        // nothing sent
    }

    public function test_login_works_with_the_right_password(): void
    {
        User::factory()->create(['email' => 'norah@example.com', 'password' => 'secret1234']);

        $response = $this->postJson('/api/login', [
            'email' => 'norah@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertStatus(200)->assertJsonStructure(['user', 'token', 'token_type', 'expires_in']);
    }

    public function test_login_fails_with_a_wrong_password_or_unknown_email(): void
    {
        User::factory()->create(['email' => 'norah@example.com', 'password' => 'secret1234']);

        $this->postJson('/api/login', ['email' => 'norah@example.com', 'password' => 'wrong'])
            ->assertStatus(401)->assertJsonPath('message', 'Invalid email or password');

        $this->postJson('/api/login', ['email' => 'nobody@example.com', 'password' => 'secret1234'])
            ->assertStatus(401)->assertJsonPath('message', 'Invalid email or password');
    }

    // Laravel remembers the logged in user between requests inside ONE test.
    // In real life every request is new, so here we reset the guards before each call.
    private function callApi(string $uri, ?string $token = null)
    {
        $this->app['auth']->forgetGuards();

        return $this->getJson($uri, $token ? ['Authorization' => "Bearer $token"] : []);
    }

    public function test_me_needs_a_valid_token(): void
    {
        $token = $this->postJson('/api/register', $this->validData())->json('token');

        $this->callApi('/api/me', $token)
            ->assertStatus(200)->assertJsonPath('data.email', 'norah@example.com');

        $this->callApi('/api/me')->assertStatus(401);
        $this->callApi('/api/me', 'not-a-token')->assertStatus(401);
        $this->callApi('/api/me', JwtService::encode(['sub' => 1, 'exp' => time() - 5]))
            ->assertStatus(401);
    }

    public function test_role_admin_middleware(): void
    {
        // a small route only for this test
        Route::middleware(['auth:api', 'role:admin'])->get('/api/_admin-only', fn () => ['ok' => true]);

        $customer = JwtService::encode(['sub' => 1, 'role' => 'customer']);
        $admin    = JwtService::encode(['sub' => 2, 'role' => 'admin']);

        $this->callApi('/api/_admin-only')->assertStatus(401);
        $this->callApi('/api/_admin-only', $customer)->assertStatus(403);
        $this->callApi('/api/_admin-only', $admin)->assertStatus(200);
    }

    // Laravel remembers the logged in user between requests inside ONE test
    private function sendApi(string $method, string $uri, ?string $token = null, array $data = [])
    {
        $this->app['auth']->forgetGuards();

        return $this->json($method, $uri, $data, $token ? ['Authorization' => "Bearer $token"] : []);
    }

    public function test_role_admin_or_staff_middleware(): void
    {
        Route::middleware(['auth:api', 'role:admin,staff'])->get('/api/_admin-or-staff', fn () => ['ok' => true]);

        $customer = JwtService::encode(['sub' => 1, 'role' => 'customer']);
        $staff    = JwtService::encode(['sub' => 2, 'role' => 'staff']);
        $admin    = JwtService::encode(['sub' => 3, 'role' => 'admin']);

        $this->callApi('/api/_admin-or-staff', $customer)->assertStatus(403);
        $this->callApi('/api/_admin-or-staff', $staff)->assertStatus(200);
        $this->callApi('/api/_admin-or-staff', $admin)->assertStatus(200);
    }

    public function test_staff_can_login_and_gets_the_staff_role(): void
    {
        User::factory()->create(['email' => 'staff@example.com', 'password' => 'secret1234', 'role' => 'staff']);

        $response = $this->postJson('/api/login', ['email' => 'staff@example.com', 'password' => 'secret1234']);

        $response->assertStatus(200)->assertJsonPath('user.role', 'staff');
        $this->assertSame('staff', JwtService::decode($response->json('token'))['role']);
    }

    public function test_admin_can_create_staff_and_list_users(): void
    {
        $admin = JwtService::encode(['sub' => 1, 'role' => 'admin']);

        $this->sendApi('POST', '/api/users', $admin, [
            'name' => 'New Staff', 'email' => 'newstaff@example.com',
            'password' => 'secret1234', 'role' => 'staff',
        ])->assertStatus(201)->assertJsonPath('data.role', 'staff');

        $this->assertDatabaseHas('users', ['email' => 'newstaff@example.com', 'role' => 'staff']);

        $this->sendApi('GET', '/api/users', $admin)->assertStatus(200)->assertJsonCount(1, 'data');
    }

    public function test_only_admin_can_manage_users(): void
    {
        $customer = JwtService::encode(['sub' => 1, 'role' => 'customer']);
        $staff    = JwtService::encode(['sub' => 2, 'role' => 'staff']);

        $this->sendApi('GET', '/api/users')->assertStatus(401);
        $this->sendApi('GET', '/api/users', $customer)->assertStatus(403);
        $this->sendApi('GET', '/api/users', $staff)->assertStatus(403);
        $this->sendApi('POST', '/api/users', $staff, [
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'secret1234', 'role' => 'admin',
        ])->assertStatus(403);
    }

    public function test_create_user_checks_the_role(): void
    {
        $admin = JwtService::encode(['sub' => 1, 'role' => 'admin']);

        $this->sendApi('POST', '/api/users', $admin, [
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'secret1234', 'role' => 'superhero',
        ])->assertStatus(422);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create(['email' => 'off@example.com', 'password' => 'secret1234', 'is_active' => false]);

        $this->postJson('/api/login', ['email' => 'off@example.com', 'password' => 'secret1234'])
            ->assertStatus(403);
    }

    public function test_admin_can_edit_deactivate_and_activate_a_user(): void
    {
        $admin = JwtService::encode(['sub' => 999, 'role' => 'admin']);
        $staff = User::factory()->create(['email' => 's@example.com', 'password' => 'secret1234', 'role' => 'staff']);

        $this->sendApi('PUT', "/api/users/{$staff->id}", $admin, ['name' => 'New Name', 'role' => 'customer'])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.role', 'customer');

        $this->sendApi('PATCH', "/api/users/{$staff->id}/deactivate", $admin)
            ->assertStatus(200)->assertJsonPath('data.is_active', false);

        $this->postJson('/api/login', ['email' => 's@example.com', 'password' => 'secret1234'])
            ->assertStatus(403);

        $this->sendApi('PATCH', "/api/users/{$staff->id}/activate", $admin)
            ->assertStatus(200)->assertJsonPath('data.is_active', true);

        $this->postJson('/api/login', ['email' => 's@example.com', 'password' => 'secret1234'])
            ->assertStatus(200);
    }

    public function test_admin_cannot_deactivate_or_demote_himself(): void
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $token = JwtService::encode(['sub' => $adminUser->id, 'role' => 'admin']);

        $this->sendApi('PATCH', "/api/users/{$adminUser->id}/deactivate", $token)->assertStatus(422);
        $this->sendApi('PUT', "/api/users/{$adminUser->id}", $token, ['role' => 'customer'])->assertStatus(422);
    }

    public function test_non_admin_cannot_edit_users(): void
    {
        $user  = User::factory()->create();
        $staff = JwtService::encode(['sub' => 2, 'role' => 'staff']);

        $this->sendApi('PUT', "/api/users/{$user->id}", $staff, ['name' => 'X'])->assertStatus(403);
        $this->sendApi('PATCH', "/api/users/{$user->id}/deactivate", $staff)->assertStatus(403);
    }

    public function test_verify_checks_the_token_and_the_account(): void
    {
        $user  = User::factory()->create();
        $token = JwtService::encode(['sub' => $user->id, 'role' => 'customer']);

        $this->callApi('/api/verify', $token)->assertStatus(200)->assertJsonPath('valid', true);

        $user->forceFill(['is_active' => false])->save();

        $this->callApi('/api/verify', $token)->assertStatus(403)->assertJsonPath('valid', false);
        $this->callApi('/api/verify')->assertStatus(401);
    }
}