<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

//Admin page:manage users (Norah).
// not touch the database-call auth-service with admin token
class AdminUserController extends Controller
{
    // GET /admin/users
    public function index()
    {
        $response = $this->send('get', '/api/users');
        if ($response && $response->status() === 401) {
            return $this->sessionExpired();
        }

        if (!$response || !$response->successful()) {
            session()->now('error',$response ? __('account.unexpected') : __('account.service_down'));

            return view('admin.users.index', ['users' => []]);
        }

        return view('admin.users.index',['users' => $response->json('data') ?? []]);
    }

    // POST /admin/users
    public function store(Request $request)
    {
        $response = $this->send('post', '/api/users', $request->only('name', 'email', 'phone', 'password', 'role'));

        return $this->done($response, __('admin_users.created'));
    }

    // GET /admin/users/{id}/edit
    public function edit($id)
    {
        $response = $this->send('get', "/api/users/{$id}");

        if ($response === null) {
            return redirect('/admin/users')->with('error', __('account.service_down'));
        }
        if ($response->status() === 401) {
            return $this->sessionExpired();
        }
        if ($response->status() === 404) {
            abort(404);
        }
        if (!$response->successful()) {
            return redirect('/admin/users')->with('error', __('account.unexpected'));
        }

        return view('admin.users.edit', ['user' => $response->json('data')]);
    }

    // PUT /admin/users/{id}
    public function update(Request $request, $id)
    {
        $data = $request->only('name', 'email', 'phone', 'role');

        // empty password = keep the old one
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        return $this->done($this->send('put', "/api/users/{$id}", $data), __('admin_users.updated'));
    }

    // POST /admin/users/{id}/deactivate
    public function deactivate($id)
    {
        return $this->done($this->send('patch', "/api/users/{$id}/deactivate"), __('admin_users.deactivated_ok'));
    }

    // POST /admin/users/{id}/activate
    public function activate($id)
    {
        return $this->done($this->send('patch', "/api/users/{$id}/activate"), __('admin_users.activated_ok'));
    }

    //call auth-service (returns null if not reachable)
    private function send(string $method, string $path, array $data = []): ?Response
    {
        try {
            return Http::baseUrl(config('services.auth.url'))
                ->acceptJson()
                ->timeout(10)
                ->withToken(session('token'))
                ->{$method}($path, $data);
        } catch (ConnectionException $e) {
            return null;
        }
    }

    // turn answer of auth-service to redirect with message
    private function done(?Response $response, string $okMessage)
    {
        if ($response === null) {
            return back()->withInput()->with('error', __('account.service_down'));
        }
        if ($response->status() === 401) {
            return $this->sessionExpired();
        }
        if ($response->status() === 403) {
            abort(403);
        }
        if ($response->status() === 404) {
            abort(404);
        }
        if ($response->status() === 422) {
            $errors = $response->json('errors');

            // field errors (email taken...) or one message (admin cannot deactivate himself)
            return $errors
                ? back()->withInput()->withErrors($errors)
                : back()->with('error', $response->json('message'));
        }
        if (!$response->successful()) {
            return back()->with('error', __('account.unexpected'));
        }

        return redirect('/admin/users')->with('success', $okMessage);
    }

    // the token expired (2 hours) = ask admin to log in again
    private function sessionExpired()
    {
        session()->forget(['token', 'name', 'email', 'role', 'user_id']);

        return redirect('/login')->with('error', __('admin_users.session_expired'));
    }
}