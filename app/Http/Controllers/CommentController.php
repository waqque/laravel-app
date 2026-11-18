<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Добавление полиморфного комментария к посту
    public function store(Request $request, int $postId)
    {
        $post = Post::withTrashed()->findOrFail($postId);

        $validated = $request->validate([
            'author_name' => 'required|min:2|max:100',
            'body' => 'required|min:2|max:1000',
        ]);

        $post->comments()->create($validated);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Комментарий добавлен!');
    }
}
