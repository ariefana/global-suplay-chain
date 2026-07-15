<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alert;
use App\Models\Recommendation;

class AlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing records to avoid constraint errors
        Recommendation::query()->delete();
        Alert::query()->delete();

        $alerts = [
            [
                'id' => 1,
                'category' => 'cuaca',
                'severity' => 'critical',
                'title' => 'Topan Tropis melanda Laut Cina Selatan',
                'location' => 'Shanghai Port (CNSHA)',
                'description' => 'Kecepatan angin melebihi 65 knot dan ombak setinggi 7 meter menyebabkan penutupan dermaga sementara selama 48 jam ke depan.',
                'mitigation' => 'Alihkan kapal kontainer ke rute selatan melalui Selat Sunda atau tunda keberangkatan kapal selama 3 hari.',
                'status' => 'active',
                'recommendations' => [
                    [
                        'option_label' => 'A',
                        'title' => 'Alihkan Kapal ke Selat Sunda',
                        'cost' => 25000,
                        'cost_pct' => 40,
                        'time' => 3,
                        'time_pct' => 35,
                        'risk' => 10,
                        'risk_pct' => 10,
                        'description' => 'Mengalihkan rute kapal menghindari daerah badai melalui jalur alternatif. Menambah biaya bahan bakar tetapi menjaga risiko kerusakan barang tetap sangat rendah.'
                    ],
                    [
                        'option_label' => 'B',
                        'title' => 'Tunda Keberangkatan & Tunggu Badai Mereda',
                        'cost' => 5000,
                        'cost_pct' => 10,
                        'time' => 5,
                        'time_pct' => 60,
                        'risk' => 15,
                        'risk_pct' => 15,
                        'description' => 'Menunggu di area sandar aman sampai kecepatan angin di bawah batas kritis. Menghemat biaya operasional rute tetapi menambah waktu delay transit kargo.'
                    ],
                    [
                        'option_label' => 'C',
                        'title' => 'Lanjutkan Pelayaran dengan Pengamanan Ekstra',
                        'cost' => 15000,
                        'cost_pct' => 25,
                        'time' => 1,
                        'time_pct' => 10,
                        'risk' => 80,
                        'risk_pct' => 80,
                        'description' => 'Memaksakan kapal berlayar melalui batas aman dengan pengawasan cuaca taktis harian. Risiko kerusakan kapal dan kargo sangat tinggi akibat angin kencang.'
                    ]
                ]
            ],
            [
                'id' => 2,
                'category' => 'geopolitik',
                'severity' => 'critical',
                'title' => 'Eskalasi Konflik Militer Terusan Suez',
                'location' => 'Port Said (EGPSD)',
                'description' => 'Serangan terhadap kapal komersial di Laut Merah memicu kenaikan premi asuransi perang sebesar 200% dan penundaan karantina.',
                'mitigation' => 'Gunakan rute Tanjung Harapan (Cape of Good Hope) untuk pelayaran dari Asia ke Eropa (+10 hari transit).',
                'status' => 'active',
                'recommendations' => [
                    [
                        'option_label' => 'A',
                        'title' => 'Alihkan Rute Melalui Tanjung Harapan',
                        'cost' => 45000,
                        'cost_pct' => 60,
                        'time' => 10,
                        'time_pct' => 85,
                        'risk' => 5,
                        'risk_pct' => 5,
                        'description' => 'Rute memutar melewati ujung selatan Afrika. Menghindari total zona bahaya keamanan dengan biaya bahan bakar tinggi dan waktu tempuh lama.'
                    ],
                    [
                        'option_label' => 'B',
                        'title' => 'Konvoi Taktis Bersama Pengawalan Militer',
                        'cost' => 15000,
                        'cost_pct' => 25,
                        'time' => 3,
                        'time_pct' => 30,
                        'risk' => 45,
                        'risk_pct' => 45,
                        'description' => 'Memasuki Terusan Suez secara berkelompok menunggu pengawalan korvet patroli bersenjata. Sisa risiko serangan asimetris masih sedang.'
                    ],
                    [
                        'option_label' => 'C',
                        'title' => 'Batalkan Pengapalan Regional & Beli Sourcing Domestik',
                        'cost' => 95000,
                        'cost_pct' => 95,
                        'time' => 2,
                        'time_pct' => 20,
                        'risk' => 0,
                        'risk_pct' => 0,
                        'description' => 'Membatalkan kontrak pengapalan laut regional dan beralih ke pemasok lokal darurat. Risiko nol, waktu cepat, namun biaya premi pembelian bahan baku lokal sangat mahal.'
                    ]
                ]
            ],
            [
                'id' => 3,
                'category' => 'valas',
                'severity' => 'warning',
                'title' => 'Lonjakan Kurs USD Terhadap IDR (+3.5%)',
                'location' => 'Pasar Spot Valas',
                'description' => 'Nilai tukar menembus batas threshold Rp 16.450 per USD, meningkatkan beban biaya impor komponen manufaktur.',
                'mitigation' => 'Aktifkan kontrak lindung nilai (hedging forward contract) senilai $50,000 USD untuk mengamankan kurs transaksi kuartal depan.',
                'status' => 'active',
                'recommendations' => [
                    [
                        'option_label' => 'A',
                        'title' => 'Aktifkan Kontrak Forward Kurs Mengikat',
                        'cost' => 3500,
                        'cost_pct' => 15,
                        'time' => 0,
                        'time_pct' => 0,
                        'risk' => 5,
                        'risk_pct' => 5,
                        'description' => 'Mengunci nilai tukar dengan bank di Rp 16.400 untuk pembayaran 30 hari depan. Menjamin stabilitas harga dengan biaya fee administrasi minimal.'
                    ],
                    [
                        'option_label' => 'B',
                        'title' => 'Konversi Transaksi ke Mata Uang Rupiah (IDR)',
                        'cost' => 12000,
                        'cost_pct' => 50,
                        'time' => 0,
                        'time_pct' => 0,
                        'risk' => 10,
                        'risk_pct' => 10,
                        'description' => 'Meminta re-negosiasi invoice dengan partner agar ditagihkan dalam IDR. Biaya restrukturisasi tagihan tinggi namun menghilangkan risiko valas selamanya.'
                    ],
                    [
                        'option_label' => 'C',
                        'title' => 'Tunda Pembayaran Menunggu Kurs Spot Kembali Normal',
                        'cost' => 0,
                        'cost_pct' => 0,
                        'time' => 15,
                        'time_pct' => 50,
                        'risk' => 75,
                        'risk_pct' => 75,
                        'description' => 'Menangguhkan pembayaran invoice sampai bulan depan dengan harapan pasar bergejolak kembali normal. Risiko denda penalti keterlambatan dan risiko nilai tukar bertambah tinggi.'
                    ]
                ]
            ],
            [
                'id' => 4,
                'category' => 'pelabuhan',
                'severity' => 'warning',
                'title' => 'Antrean Kapal Port of Los Angeles Memuncak',
                'location' => 'Los Angeles (USLAX)',
                'description' => 'Waktu dwelling meningkat menjadi 3.1 hari karena penumpukan kontainer kosong di area yard dan keterbatasan kapasitas crane.',
                'mitigation' => 'Alihkan bongkar muat kargo non-prioritas ke Port of Long Beach atau gunakan rel kereta darat pedalaman.',
                'status' => 'active',
                'recommendations' => [
                    [
                        'option_label' => 'A',
                        'title' => 'Alihkan Bongkar Muat ke Port of Oakland',
                        'cost' => 18000,
                        'cost_pct' => 30,
                        'time' => 2,
                        'time_pct' => 25,
                        'risk' => 15,
                        'risk_pct' => 15,
                        'description' => 'Mengarahkan kapal sandar di Oakland dan mentransfer kargo menggunakan truk ekspres ke Los Angeles. Mengurangi waktu antrean pelabuhan secara signifikan.'
                    ],
                    [
                        'option_label' => 'B',
                        'title' => 'Gunakan Kereta Darat Pedalaman (Intermodal)',
                        'cost' => 25000,
                        'cost_pct' => 45,
                        'time' => 4,
                        'time_pct' => 40,
                        'risk' => 10,
                        'risk_pct' => 10,
                        'description' => 'Mengirim kargo melalui koridor rel intermodal pedalaman langsung ke gudang distribusi regional. Biaya logistik kereta api sedang dengan ketepatan waktu baik.'
                    ],
                    [
                        'option_label' => 'C',
                        'title' => 'Tetap Mengikuti Antrean Kapal Sandar (Status Quo)',
                        'cost' => 6000,
                        'cost_pct' => 12,
                        'time' => 8,
                        'time_pct' => 75,
                        'risk' => 40,
                        'risk_pct' => 40,
                        'description' => 'Menunggu giliran alokasi slot dermaga di pelabuhan Los Angeles. Biaya operasional rendah namun waktu transit molor panjang dan berisiko denda keterlambatan pembeli.'
                    ]
                ]
            ],
            [
                'id' => 5,
                'category' => 'cuaca',
                'severity' => 'info',
                'title' => 'Kabut Tebal di Muara Sungai Elbe',
                'location' => 'Port of Hamburg (DEHAM)',
                'description' => 'Jarak pandang terbatas di bawah 100 meter membatasi pergerakan kapal berukuran besar hanya pada siang hari.',
                'mitigation' => 'Sesuaikan jadwal kedatangan kapal feeder regional untuk menghindari penundaan sandar.',
                'status' => 'active',
                'recommendations' => [
                    [
                        'option_label' => 'A',
                        'title' => 'Alihkan Bongkar Muat ke Port of Rotterdam',
                        'cost' => 14000,
                        'cost_pct' => 35,
                        'time' => 1.5,
                        'time_pct' => 25,
                        'risk' => 10,
                        'risk_pct' => 10,
                        'description' => 'Mengalihkan rute feeder regional ke Rotterdam dan mendistribusikan ulang via jalur darat Eropa Utara.'
                    ],
                    [
                        'option_label' => 'B',
                        'title' => 'Tunda Pelayaran Feeder Regional',
                        'cost' => 3000,
                        'cost_pct' => 10,
                        'time' => 2.5,
                        'time_pct' => 40,
                        'risk' => 15,
                        'risk_pct' => 15,
                        'description' => 'Menangguhkan pergerakan kapal feeder sampai kabut tebal mereda di esok pagi.'
                    ],
                    [
                        'option_label' => 'C',
                        'title' => 'Lanjutkan Pelayaran dengan Panduan Radar Taktis',
                        'cost' => 8000,
                        'cost_pct' => 20,
                        'time' => 0.5,
                        'time_pct' => 10,
                        'risk' => 60,
                        'risk_pct' => 60,
                        'description' => 'Berlayar dengan kecepatan lambat (dead slow ahead) menggunakan radar navigasi laut intensif. Risiko tabrakan di muara sungai cukup tinggi.'
                    ]
                ]
            ]
        ];

        foreach ($alerts as $alertData) {
            $recommendations = $alertData['recommendations'];
            unset($alertData['recommendations']);

            $alert = Alert::updateOrCreate(['id' => $alertData['id']], $alertData);

            foreach ($recommendations as $rec) {
                Recommendation::updateOrCreate(
                    [
                        'alert_id' => $alert->id,
                        'option_label' => $rec['option_label']
                    ],
                    $rec
                );
            }
        }
    }
}
