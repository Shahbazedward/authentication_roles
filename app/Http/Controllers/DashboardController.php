<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();

        // No middleware - check roles here
        if ($user->role === 'admin') {
            return view('dashboard_admin', compact('user'));
        }
        return view('dashboard_user', compact('user'));
    }
}