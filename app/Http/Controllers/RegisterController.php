<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Return view
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Modify request
        $request->request->add(['username' => Str::slug($request->username)]);

        // Validate data
        $this->validate($request, [
            'name' => 'required|max:30',
            'username' => 'required|min:3|max:20|unique:users,username',
            'email' => 'required|email|max:60|unique:users,email',
            'password' => 'required|confirmed|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username, //Helpers
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Redirect user to their profile if registration is successful
        auth()->attempt($request->only('email', 'password'));

        $username = $request->username;

        return redirect()->route('posts.index', [
            'user' => $username
        ]);
    }
}
