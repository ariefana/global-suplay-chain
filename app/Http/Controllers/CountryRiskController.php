<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CountryRisk;

class CountryRiskController extends Controller
{
    /**
     * Display the Country Risk Dashboard.
     */
    public function index()
    {
        // Fetch all country risk records sorted by risk score descending
        $countries = CountryRisk::orderBy('risk_score', 'desc')->get();

        return view('country_risk', compact('countries'));
    }

    /**
     * API: Get all country risk records.
     */
    public function apiIndex(Request $request)
    {
        $countries = CountryRisk::orderBy('risk_score', 'desc')->get();
        return response()->json($countries);
    }

    /**
     * API: Get detailed country risk profile by ISO code.
     */
    public function apiShow(Request $request)
    {
        $code = $request->query('code');
        if (!$code) {
            return response()->json(['error' => 'Country code is required'], 400);
        }

        $country = CountryRisk::where('code', strtoupper($code))->first();
        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        return response()->json($country);
    }

    /**
     * API: Get 12-month specific economic indicators for a country.
     */
    public function apiEconomicIndicators(Request $request)
    {
        $code = $request->query('code');
        $indicator = $request->query('indicator', 'inflation'); // default to inflation

        if (!$code) {
            return response()->json(['error' => 'Country code is required'], 400);
        }

        $country = CountryRisk::where('code', strtoupper($code))->first();
        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        // Generate 12 months of monthly data dynamically based on the baseline inflation or GDP
        $baseRate = (float) str_replace('%', '', $indicator === 'gdp' ? $country->gdp_growth : $country->inflation_rate);
        
        $months = ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $data = [];

        // Seed to keep it deterministic per country/indicator
        srand(crc32($country->code . $indicator));
        $currentValue = $baseRate;
        
        foreach ($months as $month) {
            // max 5% fluctuation
            $fluctuation = (rand(-100, 100) / 100.0) * ($baseRate * 0.05); 
            $currentValue = max(0.1, $currentValue + $fluctuation);
            $data[] = [
                'month' => $month,
                'value' => round($currentValue, 2)
            ];
        }

        return response()->json([
            'country' => $country->name,
            'code' => $country->code,
            'indicator' => $indicator,
            'updated_at' => $country->updated_at ? $country->updated_at->toIso8601String() : null,
            'data' => $data
        ]);
    }
}
