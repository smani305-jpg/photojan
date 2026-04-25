<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(12);
        return view('post.index', compact('posts'));
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:post,reel',
            'caption' => 'nullable|string|max:2200',
            'location' => 'nullable|string|max:255',
            'allow_comments' => 'nullable|boolean',
            'share_as_story' => 'nullable|boolean',
            'scheduled_at' => 'nullable|date',
        ]);

        if ($request->input('type') === 'reel') {
            $request->validate(['media' => 'required|mimes:mp4,mov,avi,wmv,mkv|max:51200']); // 50MB for video
        } else {
            $request->validate([
                'media' => 'required|array',
                'media.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:20480' // 20MB per image
            ]);
        }

        $post = new Post();
        $post->user_id = auth()->id();
        $post->type = $validated['type'];
        $post->caption = $validated['caption'] ?? '';
        $post->location = $validated['location'] ?? null;
        $post->allow_comments = $request->boolean('allow_comments', true);
        $post->share_as_story = $request->boolean('share_as_story', true);
        $post->scheduled_at = $validated['scheduled_at'] ?? null;
        $post->save();

        if ($request->hasFile('media')) {
            $collection = $validated['type'] === 'reel' ? 'reels' : 'posts';
            
            if (is_array($request->file('media'))) {
                foreach ($request->file('media') as $file) {
                    $post->addMedia($file)->toMediaCollection($collection);
                }
            } else {
                $post->addMediaFromRequest('media')->toMediaCollection($collection);
            }
        }

        return redirect()->route('photographer.dashboard')->with('status', ucfirst($validated['type']) . ' created successfully!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'likes']);
        return view('post.show', compact('post'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }
        return view('post.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'caption' => 'nullable|string|max:2200',
            'location' => 'nullable|string|max:255',
            'allow_comments' => 'nullable|boolean',
        ]);

        $post->update([
            'caption' => $validated['caption'] ?? '',
            'location' => $validated['location'] ?? null,
            'allow_comments' => $request->boolean('allow_comments', true),
        ]);

        return redirect()->route('photographer.dashboard')->with('status', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $post->delete();
        return redirect()->route('photographer.dashboard')->with('status', 'Post deleted successfully!');
    }
}
