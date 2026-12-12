<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

// Admin only (routes use auth:api + role:admin).
class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return UserResource::collection(User::orderBy('id')->get());
    }

    // GET /api/users/{id}
    public function show(User $user)
    {
        return new UserResource($user);
    }

    // POST /api/users  (admin creates customer / staff / admin)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email'=> 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'role' => 'required|in:customer,staff,admin',
        ]);

        $user = new User(Arr::except($data, 'role')); // role is not fillable
        $user->role = $data['role'];
        $user->save();
        $user->refresh(); // read again is_active get default (true)

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    // PUT /api/users/{id}  (admin edit user send only field to change)
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'email' => ['sometimes', 'required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'=> 'sometimes|nullable|string|max:20',
            'password' => 'sometimes|required|string|min:8',
            'role' => 'sometimes|required|in:customer,staff,admin',
            'is_active' => 'sometimes|required|boolean',
        ]);

        //admin dont lock out
        if ($this->isSelf($request, $user)) {
            $losesAdmin = isset($data['role']) && $data['role'] !== 'admin';
            $deactivates = array_key_exists('is_active', $data) && !$data['is_active'];

            if ($losesAdmin || $deactivates) {
                return $this->selfError();
            }
        }

        $user->fill(Arr::only($data, ['name', 'email', 'phone', 'password']));

        if (isset($data['role'])) {
            $user->role = $data['role'];
        }
        if (array_key_exists('is_active', $data)) {
            $user->is_active = $data['is_active'];
        }

        $user->save();

        return new UserResource($user);
    }

    // PATCH /api/users/{id}/deactivate
    public function deactivate(Request $request, User $user)
    {
        if ($this->isSelf($request, $user)) {
            return $this->selfError();
        }

        $user->is_active = false;
        $user->save();

        return new UserResource($user);
    }

    // PATCH /api/users/{id}/activate
    public function activate(User $user)
    {
        $user->is_active = true;
        $user->save();

        return new UserResource($user);
    }

    private function isSelf(Request $request, User $user): bool
    {
        return $user->id === (int) $request->user()->id;
    }

    private function selfError()
    {
        return response()->json(['message' => 'You cannot deactivate or demote your own account.'], 422);
    }
}