<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\CountryRisk;
use Illuminate\Support\Facades\Http;

#[Signature('country:update')]
#[Description('Fetch real-time country economic indicators from the World Bank API and update risk scores')]
class UpdateCountryRiskData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $countries = CountryRisk::all();

        if ($countries->isEmpty()) {
            $this->warn('No country risk records found in the database to update.');
            return Command::SUCCESS;
        }

        $baseRiskScores = [
            'EG' => 80, // Egypt
            'CN' => 65, // China
            'DE' => 40, // Germany
            'US' => 35, // USA
            'NL' => 20, // Netherlands
            'SG' => 10, // Singapore
            'JP' => 25, // Japan
            'IN' => 50, // India
            'GB' => 30, // United Kingdom
        ];

        foreach ($countries as $country) {
            $code = $country->code;

            // Fetch live inflation and GDP growth
            $liveInflation = $this->fetchIndicator($code, 'FP.CPI.TOTL.ZG'); // Inflation, consumer prices (annual %)
            $liveGdp = $this->fetchIndicator($code, 'NY.GDP.MKTP.KD.ZG'); // GDP growth (annual %)

            // Fetch 5-year histories
            $inflationHistory = $this->fetchHistory($code, 'FP.CPI.TOTL.ZG') ?? $country->inflation_history;
            $gdpHistory = $this->fetchHistory($code, 'NY.GDP.MKTP.KD.ZG') ?? $country->gdp_history;

            // Fallback to existing database values if API fails
            $inflationVal = $liveInflation !== null ? round($liveInflation, 1) : (float) str_replace('%', '', $country->inflation_rate);
            $gdpVal = $liveGdp !== null ? round($liveGdp, 1) : (float) str_replace('%', '', $country->gdp_growth);

            $newInflation = $inflationVal . '%';
            $newGdp = $gdpVal . '%';

            // Calculate risk score based on base geopolitical risk + economic adjustments
            $baseRisk = $baseRiskScores[$code] ?? 50;
            $riskAdjustment = 0;
            if ($inflationVal > 15.0) {
                $riskAdjustment += 10;
            } elseif ($inflationVal > 5.0) {
                $riskAdjustment += 5;
            }
            if ($gdpVal < 0.0) {
                $riskAdjustment += 8;
            } elseif ($gdpVal < 1.5) {
                $riskAdjustment += 3;
            }

            $newScore = max(1, min(100, $baseRisk + $riskAdjustment));

            // Dynamically assign severity based on new risk score
            $newSeverity = 'info';
            if ($newScore >= 80) {
                $newSeverity = 'critical';
            } elseif ($newScore >= 40) {
                $newSeverity = 'warning';
            }

            $country->update([
                'risk_score' => $newScore,
                'severity' => $newSeverity,
                'inflation_rate' => $newInflation,
                'gdp_growth' => $newGdp,
                'gdp_history' => $gdpHistory,
                'inflation_history' => $inflationHistory,
            ]);

            $this->info("Successfully updated economic indicators and risk for {$country->name} ({$code})");
        }

        \App\Models\NotificationPreference::updateOrCreate(
            ['key' => 'last_sync_country'],
            ['value' => \Carbon\Carbon::now()->toDateTimeString()]
        );

        $this->info('Country risk and economic indicators updated successfully.');
        return Command::SUCCESS;
    }

    /**
     * Fetch single indicator value for a country from World Bank API.
     */
    private function fetchIndicator($countryCode, $indicatorCode)
    {
        try {
            $response = Http::get("http://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicatorCode}", [
                'date' => '2020:2024',
                'format' => 'json'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data[1]) && is_array($data[1])) {
                    foreach ($data[1] as $item) {
                        if ($item['value'] !== null) {
                            return $item['value'];
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // ignore
        }
        return null;
    }

    /**
     * Fetch 5-year history of an indicator from World Bank API.
     */
    private function fetchHistory($countryCode, $indicatorCode)
    {
        try {
            $response = Http::get("http://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicatorCode}", [
                'date' => '2019:2023',
                'format' => 'json'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data[1]) && is_array($data[1])) {
                    $history = [];
                    // World Bank returns newest date first, reverse it to have older dates first
                    $items = array_reverse($data[1]);
                    foreach ($items as $item) {
                        $history[] = $item['value'] !== null ? round($item['value'], 1) : 0.0;
                    }
                    return $history;
                }
            }
        } catch (\Exception $e) {
            // ignore
        }
        return null;
    }
}
