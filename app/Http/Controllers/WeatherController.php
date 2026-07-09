<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function index()
    {
        // Mock data for extreme weather at global shipping hubs
        $weatherAlerts = [
            [
                'id' => 1,
                'location' => 'Pelabuhan Shanghai, Tiongkok',
                'lat' => 31.2304,
                'lng' => 121.4737,
                'type' => 'Typhoon',
                'title' => 'Topan "In-fa"',
                'severity' => 'critical', // critical, warning, info
                'temp' => 27,
                'wind_speed' => 90,
                'humidity' => 95,
                'status' => 'Operasional Terbatas',
                'description' => 'Topan In-fa diperkirakan melintasi jalur pelayaran Shanghai dalam 24 jam ke depan. Gelombang laut diperkirakan mencapai 6-8 meter.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 26, 'condition' => 'Hujan Badai'],
                    ['day' => 'Lusa', 'temp' => 28, 'condition' => 'Hujan Ringan'],
                    ['day' => 'Hari 3', 'temp' => 30, 'condition' => 'Berawan'],
                ]
            ],
            [
                'id' => 2,
                'location' => 'Pelabuhan Rotterdam, Belanda',
                'lat' => 51.9244,
                'lng' => 4.4777,
                'type' => 'Storm',
                'title' => 'Badai Musim Dingin "Eunice"',
                'severity' => 'warning',
                'temp' => 11,
                'wind_speed' => 75,
                'humidity' => 88,
                'status' => 'Normal dengan Peringatan',
                'description' => 'Angin kencang berkecepatan 75 km/jam berhembus dari arah barat laut. Kapal-kapal kargo disarankan berhati-hati saat bersandar.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 10, 'condition' => 'Hujan & Angin'],
                    ['day' => 'Lusa', 'temp' => 12, 'condition' => 'Berawan'],
                    ['day' => 'Hari 3', 'temp' => 13, 'condition' => 'Cerah Berawan'],
                ]
            ],
            [
                'id' => 3,
                'location' => 'Pelabuhan Los Angeles, AS',
                'lat' => 33.7432,
                'lng' => -118.2673,
                'type' => 'Fog',
                'title' => 'Kabut Tebal Musim Gugur',
                'severity' => 'warning',
                'temp' => 15,
                'wind_speed' => 10,
                'humidity' => 98,
                'status' => 'Penundaan Bongkar Muat',
                'description' => 'Visibilitas di bawah 100 meter di area pelabuhan menyebabkan penundaan lalu lintas kapal masuk dan keluar selama 6 jam.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 16, 'condition' => 'Kabut Pagi'],
                    ['day' => 'Lusa', 'temp' => 18, 'condition' => 'Cerah'],
                    ['day' => 'Hari 3', 'temp' => 19, 'condition' => 'Cerah'],
                ]
            ],
            [
                'id' => 4,
                'location' => 'Pelabuhan Singapura, Singapura',
                'lat' => 1.3521,
                'lng' => 103.8198,
                'type' => 'Rain',
                'title' => 'Hujan Lebat Muson',
                'severity' => 'info',
                'temp' => 29,
                'wind_speed' => 45,
                'humidity' => 92,
                'status' => 'Operasional Normal',
                'description' => 'Hujan deras disertai petir melanda sebagian Selat Malaka. Angin kencang sesaat namun tidak mengganggu jalur pelayaran utama.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 28, 'condition' => 'Hujan Petir'],
                    ['day' => 'Lusa', 'temp' => 29, 'condition' => 'Hujan Ringan'],
                    ['day' => 'Hari 3', 'temp' => 30, 'condition' => 'Cerah Berawan'],
                ]
            ],
            [
                'id' => 5,
                'location' => 'Pelabuhan Houston, AS',
                'lat' => 29.7604,
                'lng' => -95.3698,
                'type' => 'Hurricane',
                'title' => 'Badai Tropis "Ida"',
                'severity' => 'critical',
                'temp' => 28,
                'wind_speed' => 140,
                'humidity' => 96,
                'status' => 'Pelabuhan Tutup Sementara',
                'description' => 'Pelabuhan ditutup sepenuhnya untuk semua aktivitas kapal akibat badai kategori 2 yang mendekati pesisir Teluk Meksiko.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 25, 'condition' => 'Badai Kategori 2'],
                    ['day' => 'Lusa', 'temp' => 27, 'condition' => 'Hujan Lebat'],
                    ['day' => 'Hari 3', 'temp' => 29, 'condition' => 'Berawan'],
                ]
            ],
            [
                'id' => 6,
                'location' => 'Terusan Suez, Mesir',
                'lat' => 29.9753,
                'lng' => 32.5532,
                'type' => 'DustStorm',
                'title' => 'Badai Pasir Gurun',
                'severity' => 'warning',
                'temp' => 38,
                'wind_speed' => 65,
                'humidity' => 20,
                'status' => 'Navigasi Kecepatan Rendah',
                'description' => 'Badai pasir mengurangi jarak pandang di sepanjang terusan. Kapal-kapal diwajibkan menjaga jarak aman minimal 1,5 km.',
                'forecast' => [
                    ['day' => 'Besok', 'temp' => 39, 'condition' => 'Badai Pasir'],
                    ['day' => 'Lusa', 'temp' => 37, 'condition' => 'Cerah Berawan'],
                    ['day' => 'Hari 3', 'temp' => 36, 'condition' => 'Cerah'],
                ]
            ]
        ];

        return view('weather', compact('weatherAlerts'));
    }
}
