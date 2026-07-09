<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;

class CurrencyController extends Controller
{
    /**
     * Display the Currency Impact Dashboard.
     */
    public function index()
    {
        // Query currencies and map to include histories
        $currenciesData = Currency::with(['history' => function($query) {
            $query->orderBy('recorded_date', 'asc');
        }])->get();

        $currencies = $currenciesData->map(function($c) {
            return [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'rate' => $c->rate,
                'change' => $c->change,
                'symbol' => $c->symbol,
                'volatility_buffer' => $c->volatility_buffer,
                'history' => $c->history->pluck('rate')->toArray()
            ];
        })->toArray();

        return view('currency', compact('currencies'));
    }

    /**
     * API: Get all major currencies.
     */
    public function apiIndex()
    {
        $currenciesData = Currency::with(['history' => function($query) {
            $query->orderBy('recorded_date', 'asc');
        }])->get();

        $currencies = $currenciesData->map(function($c) {
            return [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'rate' => $c->rate,
                'change' => $c->change,
                'symbol' => $c->symbol,
                'volatility_buffer' => $c->volatility_buffer,
                'history' => $c->history->pluck('rate')->toArray()
            ];
        });

        return response()->json($currencies);
    }

    /**
     * API: Get current and historical details for a single currency.
     */
    public function apiShow(Request $request)
    {
        $code = $request->query('code');
        if (!$code) {
            return response()->json(['error' => 'Currency code is required'], 400);
        }

        $currency = Currency::where('code', strtoupper($code))->first();
        if (!$currency) {
            return response()->json(['error' => 'Currency not found'], 404);
        }

        // Get full historical records
        $history = \App\Models\ExchangeRate::where('currency_code', strtoupper($code))
            ->orderBy('recorded_date', 'asc')
            ->get(['rate', 'recorded_date']);

        return response()->json([
            'currency' => [
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
                'rate' => $currency->rate,
                'change' => $currency->change,
                'volatility_buffer' => $currency->volatility_buffer,
                'updated_at' => $currency->updated_at
            ],
            'history' => $history
        ]);
    }

    /**
     * API: Get change and volatility analysis for all currencies or a specific one.
     */
    public function apiVolatility(Request $request)
    {
        $code = $request->query('code');
        
        $query = Currency::with(['history' => function($q) {
            $q->orderBy('recorded_date', 'asc');
        }]);

        if ($code) {
            $currency = $query->where('code', strtoupper($code))->first();
            if (!$currency) {
                return response()->json(['error' => 'Currency not found'], 404);
            }
            $currencies = collect([$currency]);
        } else {
            $currencies = $query->get();
        }

        $analysis = $currencies->map(function($c) {
            $rates = $c->history->pluck('rate')->toArray();
            
            $max = count($rates) > 0 ? max($rates) : $c->rate;
            $min = count($rates) > 0 ? min($rates) : $c->rate;
            $avg = count($rates) > 0 ? array_sum($rates) / count($rates) : $c->rate;
            
            $status = 'Stabil';
            if ($c->volatility_buffer >= 4.0) {
                $status = 'Kritis';
            } elseif ($c->volatility_buffer >= 2.0) {
                $status = 'Waspada';
            }

            return [
                'code' => $c->code,
                'name' => $c->name,
                'current_rate' => $c->rate,
                'change_24h' => $c->change,
                'volatility_status' => $status,
                'volatility_buffer' => $c->volatility_buffer,
                'highest_30d' => $max,
                'lowest_30d' => $min,
                'average_30d' => round($avg, 2),
            ];
        });

        return response()->json($code ? $analysis->first() : $analysis);
    }

    /**
     * API: Get active exchange rate spike alert threshold configuration.
     */
    public function getThreshold()
    {
        $threshold = \App\Models\RateThreshold::first() ?? \App\Models\RateThreshold::create([
            'threshold' => 1.0,
            'email_alerts' => true,
            'telegram_alerts' => true
        ]);
        return response()->json($threshold);
    }

    /**
     * API: Update exchange rate spike alert threshold configuration.
     */
    public function updateThreshold(Request $request)
    {
        $validated = $request->validate([
            'threshold' => 'required|numeric|min:0.1|max:10.0',
            'email_alerts' => 'sometimes|boolean',
            'telegram_alerts' => 'sometimes|boolean',
        ]);

        $threshold = \App\Models\RateThreshold::first() ?? new \App\Models\RateThreshold();
        $threshold->threshold = $validated['threshold'];
        if (isset($validated['email_alerts'])) {
            $threshold->email_alerts = $validated['email_alerts'];
        }
        if (isset($validated['telegram_alerts'])) {
            $threshold->telegram_alerts = $validated['telegram_alerts'];
        }
        $threshold->save();

        // Re-evaluate currency rates with the new threshold and create notifications
        $newThreshold = $validated['threshold'];
        $currencies = Currency::all();
        $today = \Carbon\Carbon::now()->format('Y-m-d');

        foreach ($currencies as $c) {
            if (abs($c->change) >= $newThreshold) {
                // Check if a notification was already triggered today for this currency
                $exists = \App\Models\CurrencyNotification::where('currency_code', $c->code)
                    ->whereDate('triggered_at', $today)
                    ->exists();

                if (!$exists) {
                    $statusText = $c->change < 0 ? 'Depresiasi Tajam' : 'Apresiasi Kuat';
                    \App\Models\CurrencyNotification::create([
                        'currency_code' => $c->code,
                        'change' => $c->change,
                        'message' => "Mata uang {$c->code} mengalami {$statusText} sebesar " . ($c->change >= 0 ? '+' : '') . round($c->change, 2) . "% melebihi ambang batas {$newThreshold}%.",
                        'triggered_at' => \Carbon\Carbon::now()
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Threshold configuration updated successfully',
            'data' => $threshold
        ]);
    }

    /**
     * API: Get all active currency notifications.
     */
    public function apiNotifications()
    {
        $notifications = \App\Models\CurrencyNotification::orderBy('triggered_at', 'desc')->get();
        return response()->json($notifications);
    }
}
