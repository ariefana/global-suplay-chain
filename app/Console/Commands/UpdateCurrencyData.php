<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\RateThreshold;
use App\Models\CurrencyNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

#[Signature('currency:update')]
#[Description('Fetch real-time currency exchange rates and update historical data and threshold notifications')]
class UpdateCurrencyData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currencies = Currency::all();

        if ($currencies->isEmpty()) {
            $this->warn('No currencies found in the database to update.');
            return Command::SUCCESS;
        }

        // Get configured threshold
        $thresholdConfig = RateThreshold::first() ?? new RateThreshold(['threshold' => 1.0]);
        $threshold = $thresholdConfig->threshold;

        $today = Carbon::now()->format('Y-m-d');

        try {
            // Fetch latest rate from Open Exchange Rates (Free API)
            $response = Http::get('https://api.frankfurter.app/latest', [
                'from' => 'USD',
                'to' => 'IDR,EUR,CNY,SGD,EGP'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rates = $data['rates'];
                $usdToIdr = $rates['IDR'] ?? 0;

                // Check if we need to backfill 30 days of historical data (e.g. if exchange_rates table has < 15 records)
                $historicalCount = ExchangeRate::count();
                if ($historicalCount < 8) {
                    $this->info('Initializing 10-day historical exchange rates from Frankfurter API...');
                    $startDate = Carbon::now()->subDays(10)->format('Y-m-d');
                    $endDate = Carbon::now()->format('Y-m-d');
                    $historyResponse = Http::get("https://api.frankfurter.app/{$startDate}..{$endDate}", [
                        'from' => 'USD',
                        'to' => 'IDR,EUR,CNY,SGD,EGP'
                    ]);

                    if ($historyResponse->successful()) {
                        // Clear existing historical rates to start fresh
                        ExchangeRate::query()->delete();

                        $historyData = $historyResponse->json();
                        $datesRates = $historyData['rates'];

                        foreach ($datesRates as $date => $dayRates) {
                            $dayUsdToIdr = $dayRates['IDR'] ?? $usdToIdr;
                            
                            $calculatedRates = [
                                'USD' => round($dayUsdToIdr),
                                'EUR' => round($dayUsdToIdr / ($dayRates['EUR'] ?? 0.92)),
                                'CNY' => round($dayUsdToIdr / ($dayRates['CNY'] ?? 7.28)),
                                'SGD' => round($dayUsdToIdr / ($dayRates['SGD'] ?? 1.34)),
                                'EGP' => round($dayUsdToIdr / ($dayRates['EGP'] ?? 48.0)), // Fallback to approx 48 EGP/USD
                            ];

                            foreach ($calculatedRates as $code => $rateVal) {
                                ExchangeRate::updateOrCreate([
                                    'currency_code' => $code,
                                    'recorded_date' => $date
                                ], [
                                    'rate' => $rateVal
                                ]);
                            }
                        }
                        $this->info('Historical exchange rates initialized successfully.');
                    }
                }

                // Map currency rates against IDR
                $newRates = [
                    'USD' => round($usdToIdr),
                    'EUR' => round($usdToIdr / ($rates['EUR'] ?? 0.87)),
                    'CNY' => round($usdToIdr / ($rates['CNY'] ?? 7.25)),
                    'SGD' => round($usdToIdr / ($rates['SGD'] ?? 1.32)),
                    'EGP' => round($usdToIdr / ($rates['EGP'] ?? 48.0)),
                ];

                foreach ($currencies as $currency) {
                    $code = $currency->code;
                    if (!isset($newRates[$code])) {
                        continue;
                    }

                    $newRate = $newRates[$code];

                    // Fetch yesterday's rate to calculate change
                    $yesterday = Carbon::yesterday()->format('Y-m-d');
                    $yesterdayRecord = ExchangeRate::where('currency_code', $code)
                        ->where('recorded_date', $yesterday)
                        ->first();

                    // If yesterday is not found, fallback to 2 days ago or current rate
                    if (!$yesterdayRecord) {
                        $yesterdayRecord = ExchangeRate::where('currency_code', $code)
                            ->orderBy('recorded_date', 'desc')
                            ->where('recorded_date', '<', $today)
                            ->first();
                    }

                    $oldRate = $yesterdayRecord ? $yesterdayRecord->rate : $currency->rate;
                    $newChange = $oldRate > 0 ? (($newRate - $oldRate) / $oldRate) * 100.0 : 0.0;

                    // Update currency table values
                    $currency->update([
                        'rate' => $newRate,
                        'change' => round($newChange, 2),
                    ]);

                    // Create or update today's historical record
                    ExchangeRate::updateOrCreate(
                        [
                            'currency_code' => $code,
                            'recorded_date' => $today
                        ],
                        [
                            'rate' => $newRate
                        ]
                    );

                    // Check threshold trigger
                    if (abs($newChange) >= $threshold) {
                        $statusText = $newChange < 0 ? 'Depresiasi Tajam' : 'Apresiasi Kuat';
                        CurrencyNotification::create([
                            'currency_code' => $code,
                            'change' => round($newChange, 2),
                            'message' => "Mata uang {$code} mengalami {$statusText} sebesar " . ($newChange >= 0 ? '+' : '') . round($newChange, 2) . "% melebihi ambang batas {$threshold}%.",
                            'triggered_at' => Carbon::now()
                        ]);
                    }
                }
                $this->info('Currency exchange rates updated successfully.');
            } else {
                $this->error('Failed to update currency exchange rates: HTTP Error');
            }
        } catch (\Exception $e) {
            $this->error('Failed to update currency exchange rates: ' . $e->getMessage());
        }

        \App\Models\NotificationPreference::updateOrCreate(
            ['key' => 'last_sync_currency'],
            ['value' => \Carbon\Carbon::now()->toDateTimeString()]
        );

        return Command::SUCCESS;
    }
}
