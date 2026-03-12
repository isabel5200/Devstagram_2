<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Validate
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if it is the correct password and return a message if it is wrong
        if (!auth()->attempt($request->only('email', 'password'), $request->remember)) {
            return back()->with('message', 'Credenciales incorrectas');
        }

        // if it is correct, redirect to user's profile
        return redirect()->route('posts.index', auth()->user()->username);
    }
}
