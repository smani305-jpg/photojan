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

        // Filter by Search text (Name, Username, Bio)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $photographers = $query->get();
        $districts = District::orderBy('name')->get();
            
        return view('customer.explore', compact('photographers', 'districts'));
    }
}
