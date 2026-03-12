<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // Validate comment
        $this->validate($request, [
            'comentario' => 'required|max:255'
        ]);

        // Save comment
        Comentario::create([
            'user_id' => auth()->user()->id,
            'post_id' => $post->id,
            'comentario' => $request->comentario
        ]);

        // Success message
        return back()->with('message', 'Comment added successfully');
    }
}
