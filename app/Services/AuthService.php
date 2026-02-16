<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function getAuthenticatedUser(): ?User
    {
        return Auth::user();
    }

    public function isAuthenticated(): bool
    {
        return Auth::check();
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function isAdmin(): bool
    {
        $user = $this->getAuthenticatedUser();
        return $user ? $user->role == 1 : false;
    }
}
