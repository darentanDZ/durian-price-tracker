<?php

namespace App\Http\Controllers;

use App\Models\Stall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StallController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a listing of stalls.
     */
    public function index(Request $request)
    {
        $query = Stall::where('status', 'active')
            ->with(['user', 'reviews']);

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by verification status
        if ($request->filled('verified')) {
            $query->where('is_verified', true);
        }

        $stalls = $query->latest()->paginate(12);

        return view('stalls.index', compact('stalls'));
    }

    /**
     * Show the form for creating a new stall.
     */
    public function create()
    {
        return view('stalls.create');
    }

    /**
     * Store a newly created stall.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_phone' => 'nullable|string|max:20',
            'operating_hours' => 'nullable|array',
            'amenities' => 'nullable|array',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending'; // Requires approval

        $stall = Stall::create($validated);

        return redirect()
            ->route('stalls.show', $stall)
            ->with('success', 'Stall created successfully! It will be reviewed by our team.');
    }

    /**
     * Display the specified stall.
     */
    public function show(Stall $stall)
    {
        $stall->load(['user', 'reviews.user', 'priceEntries.variety']);

        // Get recent price entries (last 30 days)
        $recentPrices = $stall->priceEntries()
            ->with('variety')
            ->where('reported_at', '>=', now()->subDays(30))
            ->latest('reported_at')
            ->get()
            ->groupBy('variety_id');

        // Calculate average rating
        $averageRating = round($stall->reviews()->avg('rating') ?? 0, 1);
        $totalReviews = $stall->reviews()->count();

        return view('stalls.show', compact('stall', 'recentPrices', 'averageRating', 'totalReviews'));
    }

    /**
     * Show the form for editing the specified stall.
     */
    public function edit(Stall $stall)
    {
        $this->authorize('update', $stall);

        return view('stalls.edit', compact('stall'));
    }

    /**
     * Update the specified stall.
     */
    public function update(Request $request, Stall $stall)
    {
        $this->authorize('update', $stall);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_phone' => 'nullable|string|max:20',
            'operating_hours' => 'nullable|array',
            'amenities' => 'nullable|array',
        ]);

        $stall->update($validated);

        return redirect()
            ->route('stalls.show', $stall)
            ->with('success', 'Stall updated successfully!');
    }

    /**
     * Remove the specified stall.
     */
    public function destroy(Stall $stall)
    {
        $this->authorize('delete', $stall);

        $stall->delete();

        return redirect()
            ->route('stalls.index')
            ->with('success', 'Stall deleted successfully!');
    }
}
