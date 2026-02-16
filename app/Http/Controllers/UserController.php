<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index(AuthService $authService, UserService $userService)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        $users = $userService->getAllUsers();

        return view('admin.user.index', compact('users'));
    }


    public function create()
    {
        return view('admin.user.create');
    }

    public function store(UserService $userService, AuthService $authService, Request $request)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $userService->createUser($request);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to create user.' . $th->getMessage());
        }

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function update(UserService $userService, AuthService $authService, Request $request, $id)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $userService->updateUser($request, $id);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update user.' . $th->getMessage());
        }

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy(AuthService $authService, UserService $userService, $id)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (!$authService->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        try {
            $userService->deleteUser($id);
            return redirect()->route('user.index')->with('success', 'User deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete user.' . $th->getMessage());
        }
    }
}
