<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Port;
use App\Models\PortInfrastructure;
use App\Models\ShippingRoute;

class PortSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Ports
        $ports = [
            [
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
            ],
            [
                'name' => 'Tokyo Port',
                'code' => 'JPTYO',
                'country_code' => 'JP',
                'country_name' => 'Jepang',
                'status' => 'Aman',
                'severity' => 'info',
                'waiting_time' => 1.2,
                'operating_capacity' => 90,
                'waiting_ships' => 14,
                'shipping_lines' => ['NYK', 'MOL', 'K Line', 'ONE'],
                'lat' => 35.6268,
                'lng' => 139.7798,
                'history' => [1.0, 1.1, 1.3, 1.2, 1.1, 1.3, 1.2]
            ],
            [
                'name' => 'Nhava Sheva Port',
                'code' => 'INNSA',
                'country_code' => 'IN',
                'country_name' => 'India',
                'status' => 'Padat',
                'severity' => 'warning',
                'waiting_time' => 2.5,
                'operating_capacity' => 74,
                'waiting_ships' => 22,
                'shipping_lines' => ['Maersk', 'MSC', 'SCI', 'CMA CGM'],
                'lat' => 18.9489,
                'lng' => 72.9472,
                'history' => [2.1, 2.3, 2.4, 2.6, 2.5, 2.3, 2.5]
            ],
            [
                'name' => 'Felixstowe Port',
                'code' => 'GBFXT',
                'country_code' => 'GB',
                'country_name' => 'Britania Raya',
                'status' => 'Aman',
                'severity' => 'info',
                'waiting_time' => 1.9,
                'operating_capacity' => 84,
                'waiting_ships' => 16,
                'shipping_lines' => ['Evergreen', 'MSC', 'OOCL', 'Hapag-Lloyd'],
                'lat' => 51.9568,
                'lng' => 1.3061,
                'history' => [1.7, 1.8, 2.0, 1.9, 1.8, 1.9, 1.9]
            ]
        ];

        foreach ($ports as $portData) {
            Port::create($portData);
        }

        // 2. Seed Port Infrastructures
        $infrastructures = [
            [
                'port_code' => 'CNSHA',
                'berths' => 125,
                'max_draft' => 16.5,
                'area' => '320 ha',
                'cranes' => 72,
                'loading_delay' => 24,
                'customs_delay' => 16,
                'quarantine_delay' => 8
            ],
            [
                'port_code' => 'NLRTM',
                'berths' => 90,
                'max_draft' => 16.0,
                'area' => '280 ha',
                'cranes' => 54,
                'loading_delay' => 12,
                'customs_delay' => 6,
                'quarantine_delay' => 3
            ],
            [
                'port_code' => 'USLAX',
                'berths' => 80,
                'max_draft' => 15.5,
                'area' => '250 ha',
                'cranes' => 48,
                'loading_delay' => 18,
                'customs_delay' => 12,
                'quarantine_delay' => 6
            ],
            [
                'port_code' => 'EGPSD',
                'berths' => 45,
                'max_draft' => 14.5,
                'area' => '120 ha',
                'cranes' => 28,
                'loading_delay' => 36,
                'customs_delay' => 24,
                'quarantine_delay' => 12
            ],
            [
                'port_code' => 'SGSIN',
                'berths' => 110,
                'max_draft' => 16.0,
                'area' => '300 ha',
                'cranes' => 65,
                'loading_delay' => 14,
                'customs_delay' => 8,
                'quarantine_delay' => 4
            ],
            [
                'port_code' => 'DEHAM',
                'berths' => 65,
                'max_draft' => 15.0,
                'area' => '180 ha',
                'cranes' => 38,
                'loading_delay' => 16,
                'customs_delay' => 10,
                'quarantine_delay' => 5
            ],
            [
                'port_code' => 'JPTYO',
                'berths' => 70,
                'max_draft' => 15.0,
                'area' => '200 ha',
                'cranes' => 42,
                'loading_delay' => 14,
                'customs_delay' => 8,
                'quarantine_delay' => 4
            ],
            [
                'port_code' => 'INNSA',
                'berths' => 50,
                'max_draft' => 14.5,
                'area' => '150 ha',
                'cranes' => 32,
                'loading_delay' => 24,
                'customs_delay' => 18,
                'quarantine_delay' => 8
            ],
            [
                'port_code' => 'GBFXT',
                'berths' => 60,
                'max_draft' => 15.5,
                'area' => '190 ha',
                'cranes' => 35,
                'loading_delay' => 18,
                'customs_delay' => 12,
                'quarantine_delay' => 6
            ]
        ];

        foreach ($infrastructures as $infraData) {
            PortInfrastructure::create($infraData);
        }

        // 3. Seed Shipping Routes
        $routes = [
            [
                'name' => 'Rute Trans-Pasifik (Shanghai - Los Angeles)',
                'ports' => ['CNSHA', 'USLAX'],
                'coords' => [
                    [30.6256, 122.0667],
                    [35.0, 180.0],
                    [33.7431, -118.2673]
                ]
            ],
            [
                'name' => 'Rute Shanghai - Singapura',
                'ports' => ['CNSHA', 'SGSIN'],
                'coords' => [
                    [30.6256, 122.0667],
                    [15.0, 115.0],
                    [1.2644, 103.8392]
                ]
            ],
            [
                'name' => 'Rute Singapura - Port Said (Suez Canal)',
                'ports' => ['SGSIN', 'EGPSD'],
                'coords' => [
                    [1.2644, 103.8392],
                    [6.0, 80.0],
                    [12.0, 45.0],
                    [20.0, 38.0],
                    [31.2653, 32.3019]
                ]
            ],
            [
                'name' => 'Rute Port Said - Rotterdam (Mediterania)',
                'ports' => ['EGPSD', 'NLRTM'],
                'coords' => [
                    [31.2653, 32.3019],
                    [35.0, 15.0],
                    [36.0, -5.0],
                    [45.0, -10.0],
                    [51.8850, 4.2867]
                ]
            ],
            [
                'name' => 'Rute Rotterdam - Hamburg',
                'ports' => ['NLRTM', 'DEHAM'],
                'coords' => [
                    [51.8850, 4.2867],
                    [53.5244, 9.9472]
                ]
            ]
        ];

        foreach ($routes as $routeData) {
            ShippingRoute::create($routeData);
        }
    }
}
