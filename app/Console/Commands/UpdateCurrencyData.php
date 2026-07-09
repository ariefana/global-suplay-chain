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

#[Signature('currency:update')]
#[Description('Simulate fetching exchange rates and updating historical rates and notification alerts')]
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

        foreach ($currencies as $currency) {
            // Fluctuate rate slightly (e.g. -1.0% to +1.0%)
            $flucPercent = (rand(-100, 100) / 100.0) * 1.0; 
            $newRate = round($currency->rate * (1 + $flucPercent / 100.0));
            $newChange = $currency->change + $flucPercent;

            // Update currency values
            $currency->update([
                'rate' => $newRate,
                'change' => $newChange,
            ]);

            // Create or update today's historical record
            ExchangeRate::updateOrCreate(
                [
                    'currency_code' => $currency->code,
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
                    'currency_code' => $currency->code,
                    'change' => $newChange,
                    'message' => "Mata uang {$currency->code} mengalami {$statusText} sebesar " . ($newChange >= 0 ? '+' : '') . round($newChange, 2) . "% melebihi ambang batas {$threshold}%.",
                    'triggered_at' => Carbon::now()
                ]);
            }
        }

        $this->info('Currency exchange rates updated successfully.');
        return Command::SUCCESS;
    }
}
