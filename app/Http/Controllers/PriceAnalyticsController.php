<?php

namespace App\Http\Controllers;

use App\Models\DurianVariety;
use App\Models\PriceEntry;
use App\Models\Stall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PriceAnalyticsController extends Controller
{
    /**
     * Display weekly price aggregation.
     */
    public function weekly(Request $request)
    {
        $varietyId = $request->get('variety');
        $weeksToShow = $request->get('weeks', 8); // Default 8 weeks

        $varieties = DurianVariety::all();
        $selectedVariety = $varietyId ? DurianVariety::find($varietyId) : null;

        // Generate last N weeks
        $weeks = [];
        for ($i = 0; $i < $weeksToShow; $i++) {
            $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
            $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();

            $weeks[] = [
                'number' => $i,
                'label' => $weekStart->format('M d') . ' - ' . $weekEnd->format('M d, Y'),
                'start' => $weekStart,
                'end' => $weekEnd,
                'is_current' => $i === 0,
            ];
        }

        // Get weekly aggregated prices
        $weeklyData = [];
        foreach ($weeks as $week) {
            $query = PriceEntry::with(['variety', 'stall'])
                ->whereBetween('reported_at', [$week['start'], $week['end']]);

            if ($selectedVariety) {
                $query->where('variety_id', $selectedVariety->id);
            }

            $prices = $query->get();

            // Group by variety
            $varietyPrices = $prices->groupBy('variety_id')->map(function ($varietyPrices, $varietyId) use ($week) {
                $variety = $varietyPrices->first()->variety;

                return [
                    'variety' => $variety,
                    'avg_price' => round($varietyPrices->avg('price_per_kg'), 2),
                    'min_price' => round($varietyPrices->min('price_per_kg'), 2),
                    'max_price' => round($varietyPrices->max('price_per_kg'), 2),
                    'entry_count' => $varietyPrices->count(),
                    'stall_count' => $varietyPrices->unique('stall_id')->count(),
                ];
            });

            $weeklyData[] = [
                'week' => $week,
                'varieties' => $varietyPrices,
                'total_entries' => $prices->count(),
            ];
        }

        return view('analytics.weekly', compact('weeklyData', 'varieties', 'selectedVariety', 'weeksToShow'));
    }

    /**
     * Compare prices across different locations.
     */
    public function byLocation(Request $request)
    {
        $varietyId = $request->get('variety');
        $selectedVariety = $varietyId ? DurianVariety::find($varietyId) : null;

        $varieties = DurianVariety::all();

        // Get price entries grouped by location (extracted from address)
        $query = PriceEntry::with(['variety', 'stall', 'user'])
            ->where('reported_at', '>=', now()->subMonth());

        if ($selectedVariety) {
            $query->where('variety_id', $selectedVariety->id);
        }

        $priceEntries = $query->get();

        // Group by stall location (you could enhance this by adding a 'state' or 'region' field)
        $locationData = $priceEntries->groupBy(function ($entry) {
            // Extract location from address (e.g., "Johor", "Penang", etc.)
            // This is a simple implementation - you could make it more sophisticated
            $address = $entry->stall->address;

            // Common Malaysian states
            $states = ['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan',
                      'Pahang', 'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak',
                      'Selangor', 'Terengganu', 'Kuala Lumpur', 'Putrajaya'];

            foreach ($states as $state) {
                if (stripos($address, $state) !== false) {
                    return $state;
                }
            }

            return 'Other';
        });

        // Calculate statistics for each location
        $locationStats = $locationData->map(function ($entries, $location) {
            return [
                'location' => $location,
                'avg_price' => round($entries->avg('price_per_kg'), 2),
                'min_price' => round($entries->min('price_per_kg'), 2),
                'max_price' => round($entries->max('price_per_kg'), 2),
                'entry_count' => $entries->count(),
                'stall_count' => $entries->unique('stall_id')->count(),
                'varieties' => $entries->groupBy('variety_id')->map(function ($varietyEntries) {
                    return [
                        'variety' => $varietyEntries->first()->variety,
                        'avg_price' => round($varietyEntries->avg('price_per_kg'), 2),
                        'count' => $varietyEntries->count(),
                    ];
                }),
            ];
        })->sortBy('location');

        return view('analytics.by-location', compact('locationStats', 'varieties', 'selectedVariety'));
    }

    /**
     * Compare multiple varieties side-by-side.
     */
    public function compareVarieties(Request $request)
    {
        $selectedVarietyIds = $request->get('varieties', []);

        $varieties = DurianVariety::all();
        $selectedVarieties = DurianVariety::whereIn('id', $selectedVarietyIds)->get();

        $comparisonData = [];

        if ($selectedVarieties->count() > 0) {
            // Get last 30 days of data for each variety
            foreach ($selectedVarieties as $variety) {
                $prices = $variety->priceEntries()
                    ->where('reported_at', '>=', now()->subDays(30))
                    ->get();

                $comparisonData[] = [
                    'variety' => $variety,
                    'current_avg' => round($prices->where('reported_at', '>=', now()->subDay())->avg('price_per_kg'), 2),
                    'week_avg' => round($prices->where('reported_at', '>=', now()->subWeek())->avg('price_per_kg'), 2),
                    'month_avg' => round($prices->avg('price_per_kg'), 2),
                    'min_price' => round($prices->min('price_per_kg'), 2),
                    'max_price' => round($prices->max('price_per_kg'), 2),
                    'entry_count' => $prices->count(),
                    'stall_count' => $prices->unique('stall_id')->count(),
                ];
            }
        }

        return view('analytics.compare-varieties', compact('varieties', 'selectedVarieties', 'comparisonData'));
    }
}
