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
        $ports = \App\Models\Port::all();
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
