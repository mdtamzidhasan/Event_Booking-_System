<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    // get all users
    public function getUsers()
    {
        $users = User::all();
        return response()->json($users);
    }

    // get single users
    public function getUser(Request $request, $id)
    {
        $users = User::findOrFail($id);
        return response()->json($users);
    }

    // create user
    public function createUser(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8',
        ]);
        $user = User::create(($request->all()));
        return response()->json(['message' => 'User created successfully', 'user' => $user], 201);
    }


     // update user
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email,' . $id
            
        ]);
        $user = User::findOrFail($id);
        $user->update($request->all());
        return response()->json(['message' => 'User updated successfully', 'user' => $user], 201);
    }

    // delete user
    public function deleteUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'User deleted successfully'], 200);
    }
}