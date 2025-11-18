<?php

namespace App\Http\Controllers;

use App\Models\DurianVariety;
use App\Models\Stall;
use App\Models\PriceEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard with price table (CoinMarketCap-style).
     */
    public function index()
    {
        // Get all varieties with their latest price information
        $varieties = DurianVariety::with('priceEntries')
            ->get()
            ->map(function ($variety) {
                // Calculate average price for last 24 hours
                $currentPrice = $variety->priceEntries()
                    ->where('reported_at', '>=', now()->subDay())
                    ->avg('price_per_kg');

                // Calculate price from 24 hours ago
                $price24hAgo = $variety->priceEntries()
                    ->whereBetween('reported_at', [now()->subDays(2), now()->subDays(1)])
                    ->avg('price_per_kg');

                // Calculate 7-day average
                $price7dAgo = $variety->priceEntries()
                    ->whereBetween('reported_at', [now()->subDays(8), now()->subDays(7)])
                    ->avg('price_per_kg');

                // Calculate 30-day average
                $price30dAgo = $variety->priceEntries()
                    ->whereBetween('reported_at', [now()->subDays(31), now()->subDays(30)])
                    ->avg('price_per_kg');

                // Calculate percentage changes
                $change24h = $price24hAgo ? (($currentPrice - $price24hAgo) / $price24hAgo * 100) : 0;
                $change7d = $price7dAgo ? (($currentPrice - $price7dAgo) / $price7dAgo * 100) : 0;
                $change30d = $price30dAgo ? (($currentPrice - $price30dAgo) / $price30dAgo * 100) : 0;

                // Count available stalls
                $availableStalls = Stall::whereHas('priceEntries', function ($query) use ($variety) {
                    $query->where('variety_id', $variety->id)
                          ->where('reported_at', '>=', now()->subWeek());
                })->count();

                return [
                    'variety' => $variety,
                    'current_price' => $currentPrice ?? 0,
                    'change_24h' => round($change24h, 2),
                    'change_7d' => round($change7d, 2),
                    'change_30d' => round($change30d, 2),
                    'available_stalls' => $availableStalls,
                ];
            });

        // Get statistics
        $stats = [
            'total_varieties' => DurianVariety::count(),
            'total_stalls' => Stall::where('status', 'active')->count(),
            'price_entries_today' => PriceEntry::whereDate('reported_at', today())->count(),
            'total_entries' => PriceEntry::count(),
        ];

        return view('home', compact('varieties', 'stats'));
    }
}
