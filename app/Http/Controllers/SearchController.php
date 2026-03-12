<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function search(Request $request)
    {
        $request->validate([
            'search' => 'required'
        ], [
            'search.required' => 'Please enter something in the search field.'
        ]);

        $searchTerm = $request->input('search');

        $users = User::where(function ($query) use ($searchTerm) {
            $query->where('name', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('username', 'LIKE', '%' . $searchTerm . '%');
        })->get();

        return view('users.users', [
            'searchTerm' => $searchTerm,
            'users' => $users
        ]);
    }
}
