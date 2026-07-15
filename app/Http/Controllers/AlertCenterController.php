<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\Recommendation;
use App\Models\NotificationPreference;

class AlertCenterController extends Controller
{
    /**
     * Display the Alert and Decision Center Dashboard.
     */
    public function index()
    {
        $alerts = Alert::orderBy('created_at', 'desc')->get()->map(function ($alert) {
            $categoryLabel = 'Lainnya';
            $icon = 'bell';
            switch ($alert->category) {
                case 'cuaca':
                    $categoryLabel = 'Cuaca Ekstrem';
                    $icon = 'cloud-lightning';
                    break;
                case 'geopolitik':
                    $categoryLabel = 'Risiko Negara';
                    $icon = 'globe-2';
                    break;
                case 'valas':
                    $categoryLabel = 'Fluktuasi Kurs';
                    $icon = 'coins';
                    break;
                case 'pelabuhan':
                    $categoryLabel = 'Kemacetan Pelabuhan';
                    $icon = 'anchor';
                    break;
            }

            return [
                'id' => $alert->id,
                'category' => $alert->category,
                'category_label' => $categoryLabel,
                'icon' => $icon,
                'severity' => $alert->severity,
                'title' => $alert->title,
                'location' => $alert->location,
                'description' => $alert->description,
                'mitigation' => $alert->mitigation,
                'status' => $alert->status,
                'timestamp' => $alert->created_at->diffForHumans()
            ];
        });

        return view('alerts', compact('alerts'));
    }

    /**
     * Get alerts list via API.
     */
    public function apiIndex(Request $request)
    {
        $query = Alert::query();

        if ($request->has('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->has('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $alerts = $query->orderBy('created_at', 'desc')->get()->map(function ($alert) {
            $categoryLabel = 'Lainnya';
            $icon = 'bell';
            switch ($alert->category) {
                case 'cuaca':
                    $categoryLabel = 'Cuaca Ekstrem';
                    $icon = 'cloud-lightning';
                    break;
                case 'geopolitik':
                    $categoryLabel = 'Risiko Negara';
                    $icon = 'globe-2';
                    break;
                case 'valas':
                    $categoryLabel = 'Fluktuasi Kurs';
                    $icon = 'coins';
                    break;
                case 'pelabuhan':
                    $categoryLabel = 'Kemacetan Pelabuhan';
                    $icon = 'anchor';
                    break;
            }

            return [
                'id' => $alert->id,
                'category' => $alert->category,
                'category_label' => $categoryLabel,
                'icon' => $icon,
                'severity' => $alert->severity,
                'title' => $alert->title,
                'location' => $alert->location,
                'description' => $alert->description,
                'mitigation' => $alert->mitigation,
                'status' => $alert->status,
                'created_at' => $alert->created_at,
                'updated_at' => $alert->updated_at
            ];
        });

        return response()->json($alerts);
    }

    /**
     * Get single alert details via API.
     */
    public function apiShow($id)
    {
        $alert = Alert::findOrFail($id);

        $categoryLabel = 'Lainnya';
        $icon = 'bell';
        switch ($alert->category) {
            case 'cuaca':
                $categoryLabel = 'Cuaca Ekstrem';
                $icon = 'cloud-lightning';
                break;
            case 'geopolitik':
                $categoryLabel = 'Risiko Negara';
                $icon = 'globe-2';
                break;
            case 'valas':
                $categoryLabel = 'Fluktuasi Kurs';
                $icon = 'coins';
                break;
            case 'pelabuhan':
                $categoryLabel = 'Kemacetan Pelabuhan';
                $icon = 'anchor';
                break;
        }

        return response()->json([
            'id' => $alert->id,
            'category' => $alert->category,
            'category_label' => $categoryLabel,
            'icon' => $icon,
            'severity' => $alert->severity,
            'title' => $alert->title,
            'location' => $alert->location,
            'description' => $alert->description,
            'mitigation' => $alert->mitigation,
            'status' => $alert->status,
            'created_at' => $alert->created_at,
            'updated_at' => $alert->updated_at
        ]);
    }

    /**
     * Resolve/mitigate an alert via API.
     */
    public function apiMitigate($id)
    {
        $alert = Alert::findOrFail($id);
        $alert->update(['status' => 'resolved']);

        return response()->json([
            'success' => true,
            'message' => 'Mitigation applied successfully.',
            'alert' => $alert
        ]);
    }

    /**
     * Get daily supply chain risk summary.
     */
    public function apiDailySummary()
    {
        $activeAlerts = Alert::where('status', 'active')->get();
        
        $baseScore = 20;
        $criticalCount = 0;
        $warningCount = 0;
        $infoCount = 0;

        foreach ($activeAlerts as $alert) {
            if ($alert->severity === 'critical') {
                $baseScore += 20;
                $criticalCount++;
            } elseif ($alert->severity === 'warning') {
                $baseScore += 10;
                $warningCount++;
            } elseif ($alert->severity === 'info') {
                $baseScore += 5;
                $infoCount++;
            }
        }

        $score = min($baseScore, 100);

        $status = 'Operasi Normal';
        if ($score >= 70) {
            $status = 'Status Operasi Kritis';
        } elseif ($score >= 45) {
            $status = 'Status Operasi Tegang';
        }

        $highlights = "Semua parameter logistik global terpantau aman dan stabil.";
        if ($activeAlerts->count() > 0) {
            $highlights = "Sorotan Hari Ini: {$criticalCount} Peringatan Kritis, {$warningCount} Peringatan Waspada, dan {$infoCount} Peringatan Info terdeteksi pada rantai pasok global.";
        }

        return response()->json([
            'score' => $score,
            'status' => $status,
            'trend' => 4.2, // Mocked percentage trend compared to yesterday
            'critical_count' => $criticalCount,
            'warning_count' => $warningCount,
            'info_count' => $infoCount,
            'total_active' => $activeAlerts->count(),
            'highlights' => $highlights
        ]);
    }

    /**
     * Get recommendations for a specific alert with auto-recommendation logic.
     */
    public function apiRecommendations(Request $request, $alertId)
    {
        $alert = Alert::findOrFail($alertId);
        $recommendations = $alert->recommendations()->get();

        $driver = $request->input('driver', 'cost'); // cost, time, risk

        // Basic recommendation logic: find the best alternative based on priority driver
        $bestIndex = 0;
        if ($driver === 'cost') {
            $minVal = PHP_INT_MAX;
            foreach ($recommendations as $index => $rec) {
                if ($rec->cost < $minVal) {
                    $minVal = $rec->cost;
                    $bestIndex = $index;
                }
            }
        } elseif ($driver === 'time') {
            $minVal = PHP_INT_MAX;
            foreach ($recommendations as $index => $rec) {
                if ($rec->time < $minVal) {
                    $minVal = $rec->time;
                    $bestIndex = $index;
                }
            }
        } elseif ($driver === 'risk') {
            $minVal = PHP_INT_MAX;
            foreach ($recommendations as $index => $rec) {
                if ($rec->risk < $minVal) {
                    $minVal = $rec->risk;
                    $bestIndex = $index;
                }
            }
        }

        $mapped = $recommendations->map(function ($rec, $index) use ($bestIndex) {
            return [
                'id' => $rec->id,
                'alert_id' => $rec->alert_id,
                'option_label' => $rec->option_label,
                'title' => $rec->title,
                'cost' => $rec->cost,
                'cost_pct' => $rec->cost_pct,
                'time' => $rec->time,
                'time_pct' => $rec->time_pct,
                'risk' => $rec->risk,
                'risk_pct' => $rec->risk_pct,
                'description' => $rec->description,
                'recommended' => ($index === $bestIndex)
            ];
        });

        return response()->json($mapped);
    }

    /**
     * Apply a specific recommendation option.
     */
    public function apiApplyRecommendation($id)
    {
        $recommendation = Recommendation::findOrFail($id);
        
        // Mark this option as applied
        $recommendation->update(['status' => 'applied']);

        // Dismiss all other options for this alert
        Recommendation::where('alert_id', $recommendation->alert_id)
            ->where('id', '!=', $recommendation->id)
            ->update(['status' => 'dismissed']);

        // Resolve the parent alert
        $recommendation->alert->update(['status' => 'resolved']);

        return response()->json([
            'success' => true,
            'message' => 'Recommendation option applied successfully and alert marked as resolved.',
            'recommendation' => $recommendation
        ]);
    }

    /**
     * Dismiss/ignore a specific recommendation option.
     */
    public function apiDismissRecommendation($id)
    {
        $recommendation = Recommendation::findOrFail($id);
        $recommendation->update(['status' => 'dismissed']);

        return response()->json([
            'success' => true,
            'message' => 'Recommendation option dismissed successfully.',
            'recommendation' => $recommendation
        ]);
    }

    /**
     * Get user notification preferences.
     */
    public function apiGetSettings()
    {
        $defaults = [
            'notify_email' => '1',
            'notify_sms' => '0',
            'notify_web' => '1',
            'threshold_wind' => '35',
            'threshold_port_dwelling' => '3.0',
            'threshold_currency_volatility' => '2.5',
            'threshold_geopolitical_risk' => '70',
        ];

        $preferences = NotificationPreference::all()->pluck('value', 'key')->all();
        $settings = array_merge($defaults, $preferences);

        return response()->json($settings);
    }

    /**
     * Save user notification preferences.
     */
    public function apiSaveSettings(Request $request)
    {
        $settings = $request->only([
            'notify_email',
            'notify_sms',
            'notify_web',
            'threshold_wind',
            'threshold_port_dwelling',
            'threshold_currency_volatility',
            'threshold_geopolitical_risk',
        ]);

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                NotificationPreference::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $value]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Settings saved successfully.',
            'settings' => $this->apiGetSettings()->original
        ]);
    }
}
