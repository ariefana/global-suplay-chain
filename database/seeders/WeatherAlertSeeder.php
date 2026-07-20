<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WeatherAlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\WeatherAlert::create([
            'location' => 'Pelabuhan Shanghai, Tiongkok',
            'lat' => 31.2304,
            'lng' => 121.4737,
            'type' => 'Typhoon',
            'title' => 'Topan "In-fa"',
            'severity' => 'critical',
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
        ]);

        \App\Models\WeatherAlert::create([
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
        ]);

        \App\Models\WeatherAlert::create([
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
        ]);

        \App\Models\WeatherAlert::create([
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
        ]);

        \App\Models\WeatherAlert::create([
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
        ]);

        \App\Models\WeatherAlert::create([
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
        ]);

        \App\Models\WeatherAlert::create([
            'location' => 'Pelabuhan Tokyo, Jepang',
            'lat' => 35.6268,
            'lng' => 139.7798,
            'type' => 'Rain',
            'title' => 'Hujan Musiman',
            'severity' => 'info',
            'temp' => 22,
            'wind_speed' => 12,
            'humidity' => 80,
            'status' => 'Operasional Normal',
            'description' => 'Hujan ringan turun di kawasan Teluk Tokyo. Kegiatan bongkar muat kargo dan logistik kapal berjalan normal tanpa hambatan.',
            'forecast' => [
                ['day' => 'Besok', 'temp' => 23, 'condition' => 'Berawan'],
                ['day' => 'Lusa', 'temp' => 24, 'condition' => 'Cerah'],
                ['day' => 'Hari 3', 'temp' => 25, 'condition' => 'Cerah']
            ]
        ]);

        \App\Models\WeatherAlert::create([
            'location' => 'Pelabuhan Nhava Sheva, India',
            'lat' => 18.9489,
            'lng' => 72.9472,
            'type' => 'Rain',
            'title' => 'Hujan Monsun Berat',
            'severity' => 'warning',
            'temp' => 29,
            'wind_speed' => 38,
            'humidity' => 92,
            'status' => 'Normal dengan Peringatan',
            'description' => 'Hujan deras musiman berpotensi memperlambat proses transit truk logistik darat menuju area pelabuhan.',
            'forecast' => [
                ['day' => 'Besok', 'temp' => 28, 'condition' => 'Hujan Lebat'],
                ['day' => 'Lusa', 'temp' => 29, 'condition' => 'Hujan Ringan'],
                ['day' => 'Hari 3', 'temp' => 30, 'condition' => 'Cerah Berawan']
            ]
        ]);

        \App\Models\WeatherAlert::create([
            'location' => 'Pelabuhan Felixstowe, Britania Raya',
            'lat' => 51.9568,
            'lng' => 1.3061,
            'type' => 'Fog',
            'title' => 'Kabut Tebal Selat',
            'severity' => 'warning',
            'temp' => 14,
            'wind_speed' => 18,
            'humidity' => 95,
            'status' => 'Penundaan Bongkar Muat',
            'description' => 'Kabut pagi yang tebal membatasi jarak pandang kapal masuk di pelabuhan Felixstowe.',
            'forecast' => [
                ['day' => 'Besok', 'temp' => 15, 'condition' => 'Cerah Berawan'],
                ['day' => 'Lusa', 'temp' => 16, 'condition' => 'Cerah'],
                ['day' => 'Hari 3', 'temp' => 17, 'condition' => 'Cerah']
            ]
        ]);
    }
}
