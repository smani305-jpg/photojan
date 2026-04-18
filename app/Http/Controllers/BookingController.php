<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'photographer_id' => 'required|exists:users,id',
            'event_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        Booking::create([
            'customer_id' => auth()->id(),
            'photographer_id' => $request->photographer_id,
            'event_date' => $request->event_date,
            'status' => 'pending',
            'notes' => $request->notes,
            'price' => $request->price,
        ]);

        return back()->with('success', 'Booking request sent successfully!');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        // Only photographer or customer (for cancellation) can update status
        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled',
        ]);

        if (auth()->id() !== $booking->photographer_id && auth()->id() !== $booking->customer_id) {
            abort(403);
        }

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Booking status updated to ' . $request->status);
    }
}
