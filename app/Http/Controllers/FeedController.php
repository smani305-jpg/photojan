<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'media', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->where('share_as_story', false)
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->latest()
            ->get();

        $stories = Post::with(['user', 'media'])
            ->where('share_as_story', true)
            ->where('created_at', '>=', now()->subHours(24))
            ->latest()
            ->get()
            ->unique('user_id');

            
        return view('feed.index', compact('posts', 'stories'));
    }

}
