<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\NotificationPreference;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard.
     */
    public function index()
    {
        $syncTimes = [
            'weather' => NotificationPreference::where('key', 'last_sync_weather')->value('value') ?? '-',
            'currency' => NotificationPreference::where('key', 'last_sync_currency')->value('value') ?? '-',
            'country' => NotificationPreference::where('key', 'last_sync_country')->value('value') ?? '-',
        ];

        return view('admin.dashboard', compact('syncTimes'));
    }

    /**
     * Trigger manual sync for specific API.
     */
    public function sync(Request $request, $type)
    {
        $validTypes = ['weather', 'currency', 'country'];
        if (!in_array($type, $validTypes)) {
            return response()->json(['success' => false, 'error' => 'Invalid sync type'], 400);
        }

        try {
            if ($type === 'weather') {
                Artisan::call('weather:update');
            } elseif ($type === 'currency') {
                Artisan::call('currency:update');
            } elseif ($type === 'country') {
                Artisan::call('country:update');
            }

            $lastSync = Carbon::now()->toDateTimeString();

            // Explicitly record timestamp in database preferences
            NotificationPreference::updateOrCreate(
                ['key' => 'last_sync_' . $type],
                ['value' => $lastSync]
            );

            return response()->json([
                'success' => true,
                'last_sync' => $lastSync,
                'message' => 'API ' . ucfirst($type) . ' synchronized successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
