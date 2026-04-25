<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\District;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'photographer')
            ->withCount(['posts', 'likes'])
            ->with(['posts' => function($q) {
                $q->latest()->limit(1);
            }]);

        // Availability Filtering
        $date = $request->query('date');
        $filterAvailable = $request->query('availability') === 'available';

        if ($filterAvailable || $date) {
            $searchDate = $date ? \Carbon\Carbon::parse($date) : now();
            
            // Exclude photographers who have a confirmed or pending booking on this date
            $query->whereDoesntHave('bookings', function($q) use ($searchDate) {
                $q->whereDate('event_date', $searchDate)
                  ->whereIn('status', ['confirmed', 'pending']);
            });
        }

        // Filter by location (District)
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by Category (via posts)
        if ($request->filled('category')) {
            $query->whereHas('posts', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        // Filter by Search text (Name, Username, Bio)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $photographers = $query->withAvg('reviews', 'rating')->get();
        $districts = District::orderBy('name')->get();
        $categories = ['Wedding', 'Wildlife/Nature', 'Fashion/Portrait', 'Maternity/Baby', 'Product/Commercial'];
            
        return view('customer.explore', compact('photographers', 'districts', 'categories'));
    }
}

