<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.roles.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:0,1',
        ]);

        $user->role = $request->role; // assuming you use 'is_admin' column
        $user->save();

        return response()->json(['message' => 'User role updated successfully!']);
    }
}
