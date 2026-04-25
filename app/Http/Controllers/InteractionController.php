<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function toggleLike(Post $post)
    {
        $like = $post->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            return response()->json(['status' => 'unliked']);
        }

        $post->likes()->create([
            'user_id' => auth()->id()
        ]);
        
        return response()->json(['status' => 'liked']);
    }

    public function storeComment(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:1000'
        ]);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body']
        ]);

        return back()->with('success', 'Comment posted successfully');
    }
}
