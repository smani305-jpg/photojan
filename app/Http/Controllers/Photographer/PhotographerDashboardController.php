<?php

namespace App\Http\Controllers\Photographer;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

use App\Models\District;

class PhotographerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('photographer.dashboard', compact('user'));
    }

    public function show(\App\Models\User $user)
    {
        return view('photographer.dashboard', compact('user'));
    }

    public function discover(Request $request)
    {
        $query = Post::with('user')
            ->where('user_id', '!=', auth()->id());

        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function($q) use ($location) {
                $q->where('location', 'like', "%{$location}%")
                  ->orWhereHas('user', function($u) use ($location) {
                      $u->where('location', 'like', "%{$location}%");
                  });
            });
        }

        $posts = $query->latest()->inRandomOrder()->get();
        $districts = District::orderBy('name')->get();

        return view('photographer.discover', compact('posts', 'districts'));
    }
}
