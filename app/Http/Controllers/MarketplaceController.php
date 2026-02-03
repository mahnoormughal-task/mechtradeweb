<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Listing::where('status', 'active');

            // Category Filter
            if ($request->has('categories') && !empty($request->categories)) {
                $query->whereIn('category', $request->categories);
            }

            // Condition Filter
            if ($request->has('conditions') && !empty($request->conditions)) {
                $query->whereIn('condition', $request->conditions);
            }

            // Price Range
            if ($request->has('price_max') && $request->price_max != '') {
                $query->where('price', '<=', $request->price_max);
            }

            return DataTables::of($query)
                ->addColumn('image', function($row){
                    $url = $row->image_path ? asset('storage/' . $row->image_path) : 'https://via.placeholder.com/80?text=No+Img';
                    return '<img src="'.$url.'" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">';
                })
                ->addColumn('title', function($row){
                    return '<div><strong>'.$row->title.'</strong><br><small class="text-muted">'.$row->category.'</small></div>';
                })
                ->editColumn('price', function($row){
                    return '$' . number_format($row->price);
                })
                ->addColumn('action', function($row){
                    return '<a href="'.route('marketplace.show', $row->id).'" class="btn-primary btn-sm">View</a>';
                })
                ->rawColumns(['image', 'title', 'action'])
                ->make(true);
        }

        return view('marketplace');
    }

    public function show($id)
    {
        $listing = Listing::findOrFail($id);
        return view('market-details', compact('listing'));
    }

    public function create()
    {
        return view('market-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|string',
            'category' => 'required|string',
            'brand' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120', // 5MB Max
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $listing = Listing::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'price' => $validated['price'],
            'condition' => $validated['condition'],
            'category' => $validated['category'],
            'brand' => $validated['brand'] ?? null,
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('marketplace.show', $listing->id)->with('success', 'Listing published successfully!');
    }
}
