<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Fetch bookings
        $upcomingBookings = Booking::where('customer_id', $user->id)
            ->where('status', 'confirmed')
            ->where('event_date', '>=', now())
            ->with('photographer')
            ->get();
            
        $recentBookings = Booking::where('customer_id', $user->id)
            ->with('photographer')
            ->latest()
            ->limit(5)
            ->get();

        // Fetch recent conversations
        $recentChats = User::whereIn('id', function($query) use ($user) {
                $query->select('receiver_id')
                    ->from('messages')
                    ->where('sender_id', $user->id)
                    ->union(
                        \Illuminate\Support\Facades\DB::table('messages')
                            ->select('sender_id')
                            ->where('receiver_id', $user->id)
                    );
            })
            ->limit(4)
            ->get();

        return view('customer.dashboard', compact('user', 'upcomingBookings', 'recentBookings', 'recentChats'));
    }

    public function profile()
    {
        $user = auth()->user();
        
        // Fetch liked posts with their owners
        $likedPosts = \App\Models\Post::whereIn('id', function($query) use ($user) {
            $query->select('post_id')
                ->from('likes')
                ->where('user_id', $user->id);
        })->with(['user', 'likes'])->latest()->get();

        return view('customer.profile', compact('user', 'likedPosts'));
    }
}
