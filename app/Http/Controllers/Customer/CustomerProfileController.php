<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerProfileController extends Controller
{
    public function show(User $user)
    {
        if ($user->role !== 'customer') {
            return redirect()->route('photographer.profile', $user->id);
        }

        // Load liked posts to show in a grid (similar to photographer portfolio)
        $likedPosts = \App\Models\Post::whereIn('id', function($query) use ($user) {
                $query->select('post_id')
                    ->from('likes')
                    ->where('user_id', $user->id);
            })
            ->with(['media', 'user'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->get();

        return view('customer.profile', compact('user', 'likedPosts'));
    }
}
