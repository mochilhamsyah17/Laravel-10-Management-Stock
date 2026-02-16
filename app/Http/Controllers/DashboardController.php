<?php

namespace App\Http\Controllers;

use App\Services\AuthService;

class DashboardController extends Controller
{
    public function index(AuthService $authService)
    {
        if (!$authService->isAuthenticated()) {
            return redirect()->route('login');
        } else {
            return view('admin.dashboard.index');
        }
    }
}
