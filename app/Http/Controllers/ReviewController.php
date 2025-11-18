<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Stall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    /**
     * Display a listing of reviews.
     */
    public function index(Request $request)
    {
        $query = Review::with(['stall', 'user'])
            ->latest();

        // Filter by stall
        if ($request->filled('stall')) {
            $query->where('stall_id', $request->stall);
        }

        $reviews = $query->paginate(20);
        $stalls = Stall::where('status', 'active')->get();

        return view('reviews.index', compact('reviews', 'stalls'));
    }

    /**
     * Show the form for creating a new review.
     */
    public function create(Request $request)
    {
        $stallId = $request->get('stall_id');
        $stall = null;

        if ($stallId) {
            $stall = Stall::findOrFail($stallId);
        }

        $stalls = Stall::where('status', 'active')->get();

        return view('reviews.create', compact('stalls', 'stall'));
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stall_id' => 'required|exists:stalls,id',
            'rating' => 'required|integer|min:1|max:5',
            'quality_rating' => 'nullable|integer|min:1|max:5',
            'price_rating' => 'nullable|integer|min:1|max:5',
            'service_rating' => 'nullable|integer|min:1|max:5',
            'cleanliness_rating' => 'nullable|integer|min:1|max:5',
            'review_text' => 'required|string|min:10|max:1000',
        ]);

        $validated['user_id'] = Auth::id();

        $review = Review::create($validated);

        // Increment user reputation
        Auth::user()->increment('reputation_score', 10);

        return redirect()
            ->route('stalls.show', $review->stall)
            ->with('success', 'Review submitted successfully! +10 reputation points');
    }

    /**
     * Display the specified review.
     */
    public function show(Review $review)
    {
        $review->load(['stall', 'user']);

        return view('reviews.show', compact('review'));
    }

    /**
     * Mark review as helpful.
     */
    public function markHelpful(Review $review)
    {
        $review->increment('helpful_count');

        return back()->with('success', 'Thank you for your feedback!');
    }
}
