<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\RateThreshold;
use App\Models\CurrencyNotification;
use Carbon\Carbon;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currenciesData = [
            [
                'code' => 'USD',
                'name' => 'US Dollar',
                'rate' => 16350,
                'change' => 0.25,
                'symbol' => '$',
                'volatility_buffer' => 1.5,
                'history' => [
                    16210, 16225, 16200, 16215, 16240, 16230, 16255, 16245, 16260, 16250,
                    16280, 16275, 16270, 16290, 16310, 16300, 16325, 16315, 16330, 16320,
                    16340, 16335, 16350, 16345, 16360, 16350, 16355, 16340, 16365, 16350
                ]
            ],
            [
                'code' => 'EUR',
                'name' => 'Euro',
                'rate' => 17720,
                'change' => -0.12,
                'symbol' => '€',
                'volatility_buffer' => 2.0,
                'history' => [
                    17840, 17825, 17850, 17835, 17810, 17820, 17795, 17805, 17790, 17800,
                    17770, 17775, 17780, 17760, 17740, 17750, 17725, 17735, 17720, 17730,
                    17710, 17715, 17700, 17705, 17690, 17700, 17715, 17730, 17710, 17720
                ]
            ],
            [
                'code' => 'CNY',
                'name' => 'Chinese Yuan',
                'rate' => 2250,
                'change' => 0.40,
                'symbol' => '¥',
                'volatility_buffer' => 2.5,
                'history' => [
                    2210, 2212, 2208, 2215, 2218, 2216, 2222, 2220, 2225, 2223,
                    2228, 2226, 2224, 2230, 2235, 2232, 2238, 2236, 2240, 2238,
                    2244, 2242, 2245, 2243, 2248, 2245, 2247, 2244, 2252, 2250
                ]
            ],
            [
                'code' => 'SGD',
                'name' => 'Singapore Dollar',
                'rate' => 12080,
                'change' => 0.05,
                'symbol' => 'S$',
                'volatility_buffer' => 1.0,
                'history' => [
                    12010, 12015, 12005, 12020, 12030, 12025, 12035, 12030, 12040, 12035,
                    12045, 12040, 12038, 12050, 12055, 12050, 12062, 12058, 12065, 12060,
                    12070, 12065, 12072, 12068, 12075, 12070, 12078, 12072, 12085, 12080
                ]
            ],
            [
                'code' => 'EGP',
                'name' => 'Egyptian Pound',
                'rate' => 340,
                'change' => -1.50,
                'symbol' => 'E£',
                'volatility_buffer' => 5.0,
                'history' => [
                    365, 363, 360, 362, 358, 355, 357, 354, 352, 353,
                    350, 348, 349, 345, 342, 344, 341, 339, 340, 338,
                    335, 336, 333, 335, 332, 330, 332, 335, 338, 340
                ]
            ]
        ];

        // Seed currencies and their histories
        foreach ($currenciesData as $c) {
            $currency = Currency::create([
                'code' => $c['code'],
                'name' => $c['name'],
                'rate' => $c['rate'],
                'change' => $c['change'],
                'symbol' => $c['symbol'],
                'volatility_buffer' => $c['volatility_buffer']
            ]);

            // Seed historical data (last 30 days)
            $historyCount = count($c['history']);
            foreach ($c['history'] as $index => $historicalRate) {
                ExchangeRate::create([
                    'currency_code' => $c['code'],
                    'rate' => $historicalRate,
                    'recorded_date' => Carbon::now()->subDays($historyCount - 1 - $index)->format('Y-m-d')
                ]);
            }
        }

        // Seed default slider threshold (1.0%)
        RateThreshold::create([
            'threshold' => 1.0,
            'email_alerts' => true,
            'telegram_alerts' => true
        ]);

        // Seed initial notifications for currencies exceeding default threshold
        foreach ($currenciesData as $c) {
            if (abs($c['change']) >= 1.0) {
                $statusText = $c['change'] < 0 ? 'Depresiasi Tajam' : 'Apresiasi Kuat';
                CurrencyNotification::create([
                    'currency_code' => $c['code'],
                    'change' => $c['change'],
                    'message' => "Mata uang {$c['code']} mengalami {$statusText} sebesar " . ($c['change'] >= 0 ? '+' : '') . "{$c['change']}% melebihi ambang batas 1.0%.",
                    'triggered_at' => Carbon::now()
                ]);
            }
        }
    }
}
