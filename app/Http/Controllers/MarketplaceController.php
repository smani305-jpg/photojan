<?php

namespace App\Http\Controllers;

use App\Models\MarketplaceItem;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function createSell()
    {
        return view('photographer.marketplace.create', ['type' => 'sell']);
    }

    public function createRent()
    {
        return view('photographer.marketplace.create', ['type' => 'rent']);
    }

    public function createAssistant()
    {
        return view('photographer.marketplace.create', ['type' => 'assistant']);
    }

    public function createWeddingCompany()
    {
        return view('photographer.marketplace.create', ['type' => 'wedding_company']);
    }

    public function hub()
    {
        return view('marketplace.hub');
    }

    public function index(Request $request)
    {
        $type = $request->query('type', 'sell');
        $location = $request->query('location');
        $category = $request->query('category');
        $search = $request->query('search');
        
        $query = MarketplaceItem::with(['user.bookings' => function($q) {
            $q->where('event_date', '>=', now()->startOfDay())
              ->whereIn('status', ['confirmed', 'pending']);
        }, 'media'])
            ->where('type', $type);

        if ($location) {
            $query->where('location', $location);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(20);
        $districts = \App\Models\District::orderBy('name')->get();

        return view('marketplace.index', compact('items', 'type', 'districts', 'location'));
    }

    public function suggestions(Request $request)
    {
        $search = $request->query('query');
        $type = $request->query('type');

        if (!$search) {
            return response()->json([]);
        }

        $suggestions = MarketplaceItem::where('type', $type)
            ->where('title', 'like', "%{$search}%")
            ->limit(5)
            ->pluck('title');

        return response()->json($suggestions);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:sell,rent,assistant,wedding_company',
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'condition' => 'nullable|string',
            'location' => 'nullable|string',
            'contact_number' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $item = MarketplaceItem::create([
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'condition' => $validated['condition'],
            'location' => $validated['location'],
            'contact_number' => $validated['contact_number'],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $item->addMedia($image)->toMediaCollection('marketplace_images');
            }
        }

        return redirect()->route('hub')->with('success', ucfirst(str_replace('_', ' ', $validated['type'])) . ' item listed successfully!');
    }
}
