<?php

namespace App\Http\Controllers;

use App\Models\WeatherAlert;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Display the weather map view with alerts.
     */
    public function index()
    {
        $weatherAlerts = WeatherAlert::all();

        return view('weather', compact('weatherAlerts'));
    }

    /**
     * Get weather alerts in JSON format for the API.
     */
    public function apiIndex()
    {
        $weatherAlerts = WeatherAlert::all();

        return response()->json([
            'status' => 'success',
            'data' => $weatherAlerts
        ]);
    }

    /**
     * Search weather alerts in database by query.
     */
    public function apiSearch(Request $request)
    {
        $query = $request->input('q') ?? $request->input('query');

        $alerts = WeatherAlert::query()
            ->when($query, function ($q) use ($query) {
                $q->where('location', 'like', '%' . $query . '%')
                  ->orWhere('title', 'like', '%' . $query . '%')
                  ->orWhere('type', 'like', '%' . $query . '%');
            })
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $alerts
        ]);
    }

    /**
     * Get details of a weather alert by coordinates.
     */
    public function apiShowByCoordinates(Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');

        if ($lat === null || $lng === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Latitude and longitude parameters are required.'
            ], 400);
        }

        // Find alert within a small coordinate window to avoid floating point precision issues
        $alert = WeatherAlert::whereBetween('lat', [(float)$lat - 0.01, (float)$lat + 0.01])
            ->whereBetween('lng', [(float)$lng - 0.01, (float)$lng + 0.01])
            ->first();

        if (!$alert) {
            return response()->json([
                'status' => 'error',
                'message' => 'No weather alert found at the specified coordinates.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $alert
        ]);
    }
}
