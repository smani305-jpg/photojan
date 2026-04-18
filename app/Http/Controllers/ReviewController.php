<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        if (auth()->id() !== $booking->customer_id || $booking->status !== 'completed') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => auth()->id(),
            'photographer_id' => $booking->photographer_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}
