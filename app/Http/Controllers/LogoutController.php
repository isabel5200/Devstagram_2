<?php

namespace App\Http\Controllers;

class LogoutController extends Controller
{
    // Logout
    public function store()
    {
        auth()->logout();

        return redirect()->route('login');
    }
}
