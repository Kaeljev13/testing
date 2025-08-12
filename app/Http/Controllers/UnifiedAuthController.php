<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UnifiedAuthController extends Controller
{
    /**
     * Show the unified login form
     */
    public function showLoginForm()
    {
        return view('auth.unified-login');
    }
}
