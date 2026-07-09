<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortController extends Controller
{
    /**
     * Display the Port Location Dashboard.
     */
    public function index()
    {
        // Mock dataset representing major global logistics ports
        $ports = [
            [
                'id' => 1,
                'name' => 'Shanghai Port',
                'code' => 'CNSHA',
                'country_code' => 'CN',
                'country_name' => 'Tiongkok',
                'status' => 'Padat',
                'severity' => 'warning',
                'waiting_time' => 2.8,
                'operating_capacity' => 85,
                'waiting_ships' => 45,
                'shipping_lines' => ['COSCO', 'Maersk', 'MSC', 'ONE'],
                'lat' => 30.6256,
                'lng' => 122.0667,
                'history' => [2.1, 2.3, 2.5, 2.6, 2.9, 2.7, 2.8]
            ],
            [
                'id' => 2,
                'name' => 'Rotterdam Port',
                'code' => 'NLRTM',
                'country_code' => 'NL',
                'country_name' => 'Belanda',
                'status' => 'Aman',
                'severity' => 'info',
                'waiting_time' => 1.1,
                'operating_capacity' => 92,
                'waiting_ships' => 12,
                'shipping_lines' => ['Maersk', 'MSC', 'CMA CGM', 'Hapag-Lloyd'],
                'lat' => 51.8850,
                'lng' => 4.2867,
                'history' => [1.0, 1.2, 1.1, 1.1, 1.3, 1.2, 1.1]
            ],
            [
                'id' => 3,
                'name' => 'Port of Los Angeles',
                'code' => 'USLAX',
                'country_code' => 'US',
                'country_name' => 'Amerika Serikat',
                'status' => 'Padat',
                'severity' => 'warning',
                'waiting_time' => 3.1,
                'operating_capacity' => 78,
                'waiting_ships' => 28,
                'shipping_lines' => ['ONE', 'Evergreen', 'Yang Ming', 'HMM'],
                'lat' => 33.7431,
                'lng' => -118.2673,
                'history' => [2.8, 2.9, 3.2, 3.0, 3.3, 3.2, 3.1]
            ],
            [
                'id' => 4,
                'name' => 'Port Said',
                'code' => 'EGPSD',
                'country_code' => 'EG',
                'country_name' => 'Mesir',
                'status' => 'Kritis',
                'severity' => 'critical',
                'waiting_time' => 4.8,
                'operating_capacity' => 60,
                'waiting_ships' => 62,
                'shipping_lines' => ['MSC', 'CMA CGM', 'COSCO', 'Hapag-Lloyd'],
                'lat' => 31.2653,
                'lng' => 32.3019,
                'history' => [3.2, 3.5, 4.0, 4.2, 4.6, 4.7, 4.8]
            ],
            [
                'id' => 5,
                'name' => 'Singapore Port',
                'code' => 'SGSIN',
                'country_code' => 'SG',
                'country_name' => 'Singapura',
                'status' => 'Aman',
                'severity' => 'info',
                'waiting_time' => 1.8,
                'operating_capacity' => 96,
                'waiting_ships' => 18,
                'shipping_lines' => ['PIL', 'Maersk', 'Ocean Network Express', 'CMA CGM'],
                'lat' => 1.2644,
                'lng' => 103.8392,
                'history' => [1.5, 1.6, 1.7, 1.6, 1.8, 1.9, 1.8]
            ],
            [
                'id' => 6,
                'name' => 'Port of Hamburg',
                'code' => 'DEHAM',
                'country_code' => 'DE',
                'country_name' => 'Jerman',
                'status' => 'Padat',
                'severity' => 'warning',
                'waiting_time' => 1.5,
                'operating_capacity' => 82,
                'waiting_ships' => 15,
                'shipping_lines' => ['Hapag-Lloyd', 'MSC', 'COSCO', 'ONE'],
                'lat' => 53.5244,
                'lng' => 9.9472,
                'history' => [1.3, 1.4, 1.5, 1.6, 1.5, 1.4, 1.5]
            ]
        ];

        return view('ports', compact('ports'));
    }

    /**
     * API: Get all ports list along with coordinates.
     */
    public function apiIndex()
    {
        $ports = \App\Models\Port::all();
        return response()->json($ports);
    }

    /**
     * API: Get congestion status and waiting metrics for all ports.
     */
    public function apiCongestion()
    {
        $ports = \App\Models\Port::get(['code', 'name', 'status', 'severity', 'waiting_time', 'waiting_ships', 'operating_capacity']);
        return response()->json($ports);
    }

    /**
     * API: Get infrastructure details for a specific port.
     */
    public function apiInfrastructure(Request $request)
    {
        $code = $request->query('code');
        if (!$code) {
            return response()->json(['error' => 'Port code is required'], 400);
        }

        $port = \App\Models\Port::where('code', strtoupper($code))->first();
        if (!$port) {
            return response()->json(['error' => 'Port not found'], 404);
        }

        // Get linked infrastructure details
        $infra = $port->infrastructure;

        return response()->json([
            'port' => [
                'code' => $port->code,
                'name' => $port->name,
                'country_name' => $port->country_name,
                'status' => $port->status,
                'severity' => $port->severity
            ],
            'infrastructure' => $infra
        ]);
    }

    /**
     * API: Get shipping routes connectivity and transit time estimations.
     */
    public function apiRoutes()
    {
        $routes = \App\Models\ShippingRoute::all();
        $ports = \App\Models\Port::all()->keyBy('code');

        $result = $routes->map(function ($route) use ($ports) {
            $baseTime = 10;
            if (str_contains($route->name, 'Trans-Pasifik')) {
                $baseTime = 14;
            } elseif (str_contains($route->name, 'Shanghai - Singapura')) {
                $baseTime = 5;
            } elseif (str_contains($route->name, 'Singapura - Port Said')) {
                $baseTime = 10;
            } elseif (str_contains($route->name, 'Port Said - Rotterdam')) {
                $baseTime = 8;
            } elseif (str_contains($route->name, 'Rotterdam - Hamburg')) {
                $baseTime = 1;
            }

            $delay = 0;
            foreach ($route->ports as $portCode) {
                if (isset($ports[$portCode])) {
                    $delay += $ports[$portCode]->waiting_time;
                }
            }

            return [
                'id' => $route->id,
                'name' => $route->name,
                'ports' => $route->ports,
                'coords' => $route->coords,
                'estimation' => [
                    'base_transit_days' => $baseTime,
                    'congestion_delay_days' => round($delay, 1),
                    'total_estimated_days' => round($baseTime + $delay, 1)
                ]
            ];
        });

        return response()->json($result);
    }

    /**
     * API SSE: Stream real-time port congestion updates.
     */
    public function apiStream()
    {
        return new StreamedResponse(function () {
            for ($i = 0; $i < 3; $i++) {
                $port = \App\Models\Port::inRandomOrder()->first();
                if ($port) {
                    $change = rand(-2, 2);
                    $port->waiting_ships = max(5, $port->waiting_ships + $change);
                    $port->waiting_time = max(0.5, round($port->waiting_time + ($change * 0.2), 1));
                    
                    if ($port->waiting_time >= 4.0) {
                        $port->status = 'Kritis';
                        $port->severity = 'critical';
                    } elseif ($port->waiting_time >= 2.0) {
                        $port->status = 'Padat';
                        $port->severity = 'warning';
                    } else {
                        $port->status = 'Aman';
                        $port->severity = 'info';
                    }
                    
                    $hist = $port->history;
                    array_shift($hist);
                    $hist[] = $port->waiting_time;
                    $port->history = $hist;
                    $port->save();

                    echo "data: " . json_encode($port) . "\n\n";
                }
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
