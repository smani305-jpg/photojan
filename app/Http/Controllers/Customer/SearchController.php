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

        // Filter by Price Range
        if ($request->filled('min_price')) {
            $query->where('starting_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('starting_price', '<=', $request->max_price);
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
        $categories = ['Wedding', 'Wildlife/Nature', 'Fashion/Portrait', 'Maternity/Baby', 'Product/Commercial', 'Travel/Event'];
            
        return view('customer.explore', compact('photographers', 'districts', 'categories'));
    }
}

