<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountryRiskController extends Controller
{
    /**
     * Display the Country Risk Dashboard.
     */
    public function index()
    {
        // Mock data for country risk profiles
        $countries = [
            [
                'id' => 1,
                'name' => 'Mesir',
                'code' => 'EG',
                'region' => 'Timur Tengah',
                'risk_score' => 85,
                'severity' => 'critical',
                'gdp_growth' => '3.8%',
                'inflation_rate' => '28.5%',
                'currency' => 'EGP (Egyptian Pound)',
                'geopolitical_status' => 'Ketidakstabilan Tinggi (Krisis Laut Merah)',
                'logistics_risk' => 'Blokade sebagian rute Terusan Suez menyebabkan kapal harus dialihkan memutari Tanjung Harapan (Afrika), menambah waktu pengiriman 10-14 hari.',
                'lat' => 26.8206,
                'lng' => 30.8025,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'B- (Negatif)',
                'stability_index' => '24/100 (Sangat Tidak Stabil)',
                'currency_volatility' => 'Tinggi (+15% depresiasi tahunan)',
                'ports_list' => ['Pelabuhan Port Said', 'Pelabuhan Alexandria', 'Pelabuhan Damietta'],
                'waiting_time' => '4.8 Hari (Meningkat karena gangguan rute)',
                'tariff_info' => 'Biaya transit Terusan Suez naik sebesar 15% untuk kompensasi penurunan volume kapal.',
                'mitigation_strategy' => 'Disarankan mengalihkan kargo non-sensitif waktu (seperti komoditas kering) melalui rute Cape of Good Hope dengan memesan slot kapal 4 minggu lebih awal. Untuk barang berharga tinggi, gunakan moda kargo udara via Hub Dubai.',
                
                // Historical Trends (5 Years: 2022 - 2026)
                'gdp_history' => [6.6, 4.2, 3.8, 3.5, 3.8],
                'inflation_history' => [8.5, 13.9, 24.1, 33.7, 28.5]
            ],
            [
                'id' => 2,
                'name' => 'Tiongkok',
                'code' => 'CN',
                'region' => 'Asia Timur',
                'risk_score' => 70,
                'severity' => 'warning',
                'gdp_growth' => '4.8%',
                'inflation_rate' => '2.5%',
                'currency' => 'CNY (Renminbi)',
                'geopolitical_status' => 'Tegangan Menengah (Tarif Dagang & Selat Taiwan)',
                'logistics_risk' => 'Penerapan tarif bea masuk baru oleh negara-negara barat serta patroli militer intensif di Selat Taiwan memicu keterlambatan inspeksi dokumen bea cukai.',
                'lat' => 35.8617,
                'lng' => 104.1954,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'A+ (Stabil)',
                'stability_index' => '55/100 (Tegangan Sedang)',
                'currency_volatility' => 'Rendah (Intervensi Bank Sentral kuat)',
                'ports_list' => ['Pelabuhan Shanghai (Sangat Padat)', 'Pelabuhan Shenzhen', 'Pelabuhan Ningbo-Zhoushan'],
                'waiting_time' => '2.8 Hari',
                'tariff_info' => 'Kenaikan tarif impor 25% oleh AS untuk sektor kendaraan listrik, baja, dan baterai lithium.',
                'mitigation_strategy' => 'Gunakan skema pemindahan muatan (transshipment) melalui pelabuhan pihak ketiga di Vietnam (Hai Phong) atau Malaysia (Tanjung Pelepas) untuk menghindari tarif langsung. Lindungi nilai transaksi perdagangan menggunakan kontrak hedging Yuan (CNY).',
                
                // Historical Trends
                'gdp_history' => [8.1, 3.0, 5.2, 4.6, 4.8],
                'inflation_history' => [0.9, 2.0, 0.2, 1.0, 2.5]
            ],
            [
                'id' => 3,
                'name' => 'Jerman',
                'code' => 'DE',
                'region' => 'Eropa',
                'risk_score' => 45,
                'severity' => 'warning',
                'gdp_growth' => '-0.1%',
                'inflation_rate' => '2.2%',
                'currency' => 'EUR (Euro)',
                'geopolitical_status' => 'Stabil dengan Tekanan Ekonomi (Krisis Energi)',
                'logistics_risk' => 'Kelesuan manufaktur di zona Euro dan keterbatasan pasokan gas murah memicu perlambatan rantai pasokan bahan mentah untuk industri.',
                'lat' => 51.1657,
                'lng' => 10.4515,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'AAA (Stabil)',
                'stability_index' => '82/100 (Sangat Stabil)',
                'currency_volatility' => 'Sangat Rendah',
                'ports_list' => ['Pelabuhan Hamburg', 'Pelabuhan Bremen', 'Pelabuhan Wilhelmshaven'],
                'waiting_time' => '1.5 Hari',
                'tariff_info' => 'Kepatuhan terhadap batas emisi karbon baru (CBAM) Eropa mewajibkan pelaporan emisi karbon ekstra pada barang masuk.',
                'mitigation_strategy' => 'Diversifikasi pemasok energi dan bahan setengah jadi di luar Eropa Tengah (seperti Spanyol atau Maroko). Lakukan audit kesiapan CBAM (Carbon Border Adjustment Mechanism) pada eksportir mitra untuk menghindari denda bea cukai.',
                
                // Historical Trends
                'gdp_history' => [2.6, 1.8, -0.3, 0.2, -0.1],
                'inflation_history' => [3.1, 7.9, 5.9, 2.5, 2.2]
            ],
            [
                'id' => 4,
                'name' => 'Amerika Serikat',
                'code' => 'US',
                'region' => 'Amerika Utara',
                'risk_score' => 40,
                'severity' => 'warning',
                'gdp_growth' => '2.1%',
                'inflation_rate' => '3.2%',
                'currency' => 'USD (US Dollar)',
                'geopolitical_status' => 'Stabil (Potensi Mogok Serikat Pekerja)',
                'logistics_risk' => 'Negosiasi kontrak pekerja pelabuhan West Coast yang berjalan lambat menimbulkan ancaman pemogokan kerja yang dapat menghambat impor kontainer.',
                'lat' => 37.0902,
                'lng' => -95.7129,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'AA+ (Stabil)',
                'stability_index' => '78/100 (Stabil)',
                'currency_volatility' => 'Sangat Rendah (Mata Uang Cadangan Dunia)',
                'ports_list' => ['Pelabuhan Los Angeles', 'Pelabuhan Long Beach', 'Pelabuhan New York/New Jersey'],
                'waiting_time' => '3.1 Hari (Potensi meningkat jika mogok terjadi)',
                'tariff_info' => 'Perang tarif bilateral berkelanjutan dengan Tiongkok dan Uni Eropa terkait subsidi teknologi hijau.',
                'mitigation_strategy' => 'Alihkan rute pengiriman kargo laut dari pelabuhan West Coast (LA/Long Beach) ke pelabuhan East Coast (Savannah atau Houston) guna memitigasi risiko macet total jika negosiasi serikat pekerja ILA/ILWU menemui jalan buntu.',
                
                // Historical Trends
                'gdp_history' => [5.7, 1.9, 2.5, 2.4, 2.1],
                'inflation_history' => [4.7, 8.0, 4.1, 3.4, 3.2]
            ],
            [
                'id' => 5,
                'name' => 'Belanda',
                'code' => 'NL',
                'region' => 'Eropa',
                'risk_score' => 20,
                'severity' => 'info',
                'gdp_growth' => '1.5%',
                'inflation_rate' => '1.8%',
                'currency' => 'EUR (Euro)',
                'geopolitical_status' => 'Sangat Stabil',
                'logistics_risk' => 'Tidak ada hambatan geopolitik yang signifikan. Hambatan kecil hanya berupa pengetatan inspeksi regulasi emisi karbon baru (Green Deal) di pelabuhan.',
                'lat' => 52.1326,
                'lng' => 5.2913,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'AAA (Stabil)',
                'stability_index' => '90/100 (Sangat Aman)',
                'currency_volatility' => 'Sangat Rendah',
                'ports_list' => ['Pelabuhan Rotterdam (Hub Utama)', 'Pelabuhan Amsterdam'],
                'waiting_time' => '1.1 Hari',
                'tariff_info' => 'Tarif impor Uni Eropa standar. Bebas tarif untuk anggota intra-EU.',
                'mitigation_strategy' => 'Pertahankan Belanda sebagai pelabuhan pintu masuk (gateway) utama untuk distribusi Eropa Barat karena efisiensi logistik yang sangat tinggi. Fokus pada digitalisasi manifes kepabeanan pra-kedatangan untuk mempercepat clearance.',
                
                // Historical Trends
                'gdp_history' => [4.9, 0.4, 0.9, 1.2, 1.5],
                'inflation_history' => [10.0, 3.8, 1.6, 1.5, 1.8]
            ],
            [
                'id' => 6,
                'name' => 'Singapura',
                'code' => 'SG',
                'region' => 'Asia Tenggara',
                'risk_score' => 12,
                'severity' => 'info',
                'gdp_growth' => '2.5%',
                'inflation_rate' => '2.0%',
                'currency' => 'SGD (Singapore Dollar)',
                'geopolitical_status' => 'Sangat Stabil',
                'logistics_risk' => 'Keamanan rute laut terjamin tinggi. Risiko utama berupa kepadatan lalu lintas kapal karena lonjakan volume kapal yang mengalihkan rute dari Laut Merah.',
                'lat' => 1.3521,
                'lng' => 103.8198,
                
                // Deep Analysis Modal Info
                'credit_rating' => 'AAA (Stabil)',
                'stability_index' => '95/100 (Sangat Aman)',
                'currency_volatility' => 'Sangat Rendah',
                'ports_list' => ['Pelabuhan Keppel', 'Pelabuhan Pasir Panjang', 'Tuas Mega Port'],
                'waiting_time' => '1.8 Hari (Sedikit meningkat karena antrean bunkering)',
                'tariff_info' => 'Free Trade Port (Bebas bea masuk untuk hampir seluruh barang komoditas impor).',
                'mitigation_strategy' => 'Gunakan opsi pengapalan LCL (Less than Container Load) konsolidasi di Singapura untuk pergudangan regional. Untuk bunkering (pengisian bahan bakar), jadwalkan antrean minimal 7 hari sebelum kedatangan kapal.',
                
                // Historical Trends
                'gdp_history' => [8.9, 3.6, 1.1, 2.1, 2.5],
                'inflation_history' => [2.3, 6.1, 4.8, 2.4, 2.0]
            ]
        ];

        return view('country_risk', compact('countries'));
    }
}
