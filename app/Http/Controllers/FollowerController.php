<?php

namespace App\Http\Controllers;

use App\Models\User;

class FollowerController extends Controller
{
    // Follow user
    public function store(User $user)
    {
        $user->followers()->attach(auth()->user()->id);

        return back();
    }

    // Unfollow user
    public function destroy(User $user)
    {
        $user->followers()->detach(auth()->user()->id);

        return back();
    }
}
