<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
