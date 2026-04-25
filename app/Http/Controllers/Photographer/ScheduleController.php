<?php

namespace App\Http\Controllers\Photographer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $photographer = auth()->user();
        
        // Fetch all bookings for the photographer
        $bookings = Booking::with('customer')
            ->where('photographer_id', $photographer->id)
            ->get();
            
        return view('photographer.schedule', compact('photographer', 'bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $photographer = auth()->user();

        // Check if date is already booked and not cancelled
        $exists = Booking::where('photographer_id', $photographer->id)
            ->whereDate('event_date', $request->event_date)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'This date is already booked.');
        }

        Booking::create([
            'photographer_id' => $photographer->id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'event_date' => Carbon::parse($request->event_date)->startOfDay(),
            'status' => 'confirmed', // As requested, manual bookings are instantly confirmed
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Date booked successfully.');
    }
}
