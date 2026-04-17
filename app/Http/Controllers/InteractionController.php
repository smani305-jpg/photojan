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
        $existingLike = Like::where('user_id', auth()->id())->where('post_id', $post->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            return response()->json(['status' => 'unliked']);
        } else {
            Like::create([
                'user_id' => auth()->id(),
                'post_id' => $post->id
            ]);
            return response()->json(['status' => 'liked']);
        }
    }

    public function storeComment(Request $request, Post $post)
    {
        $request->validate([
            'body' => 'required|string|max:1000'
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'body' => $request->body
        ]);

        return back();
    }
}
