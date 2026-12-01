<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

// Admin only
// Register= makes customer- this is admin creates staff 
class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return UserResource::collection(User::orderBy('id')->get());
    }

    // POST /api/users
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'role' => 'required|in:customer,staff,admin',
        ]);

        $user = new User(Arr::except($data, 'role')); // role is not fillable
        $user->role = $data['role']; //admin set it 
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(201);
    }
}