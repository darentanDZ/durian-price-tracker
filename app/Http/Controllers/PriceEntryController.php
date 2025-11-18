<?php

namespace App\Http\Controllers;

use App\Models\PriceEntry;
use App\Models\Stall;
use App\Models\DurianVariety;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PriceEntryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    /**
     * Display a listing of recent price entries.
     */
    public function index(Request $request)
    {
        $query = PriceEntry::with(['stall', 'variety', 'user'])
            ->latest('reported_at');

        // Filter by variety
        if ($request->filled('variety')) {
            $query->where('variety_id', $request->variety);
        }

        // Filter by stall
        if ($request->filled('stall')) {
            $query->where('stall_id', $request->stall);
        }

        // Filter by price type
        if ($request->filled('price_type')) {
            $query->where('price_type', $request->price_type);
        }

        $prices = $query->paginate(20);
        $varieties = DurianVariety::all();
        $stalls = Stall::where('status', 'active')->get();

        return view('prices.index', compact('prices', 'varieties', 'stalls'));
    }

    /**
     * Show the form for creating a new price entry.
     */
    public function create()
    {
        $stalls = Stall::where('status', 'active')->get();
        $varieties = DurianVariety::all();

        return view('prices.create', compact('stalls', 'varieties'));
    }

    /**
     * Store a newly created price entry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stall_id' => 'required|exists:stalls,id',
            'variety_id' => 'required|exists:durian_varieties,id',
            'price_per_kg' => 'nullable|numeric|min:0',
            'price_per_fruit' => 'nullable|numeric|min:0',
            'quality_notes' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // At least one price type must be provided
        if (empty($validated['price_per_kg']) && empty($validated['price_per_fruit'])) {
            return back()
                ->withErrors(['price' => 'Please provide at least one price (per kg or per fruit)'])
                ->withInput();
        }

        $validated['user_id'] = Auth::id();
        $validated['reported_at'] = now();

        // Determine price type and source type based on user role
        $user = Auth::user();
        if ($user->isAdmin()) {
            $validated['price_type'] = 'official';
            $validated['source_type'] = 'admin';
        } elseif ($user->isVerifiedSeller()) {
            $validated['price_type'] = 'verified_seller';
            $validated['source_type'] = 'seller';
        } elseif ($user->isSeller()) {
            $validated['price_type'] = 'crowdsourced';
            $validated['source_type'] = 'seller';
        } else {
            $validated['price_type'] = 'crowdsourced';
            $validated['source_type'] = 'customer';
        }

        $priceEntry = PriceEntry::create($validated);

        // Increment user reputation
        Auth::user()->increment('reputation_score', 5);

        return redirect()
            ->route('stalls.show', $priceEntry->stall)
            ->with('success', 'Price entry submitted successfully! +5 reputation points');
    }

    /**
     * Display the specified price entry.
     */
    public function show(PriceEntry $priceEntry)
    {
        $priceEntry->load(['stall', 'variety', 'user']);

        return view('prices.show', compact('priceEntry'));
    }
}
