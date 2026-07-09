<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\CountryRisk;

#[Signature('country:update')]
#[Description('Simulate daily updates for country economic, geopolitical, and logistics risk data')]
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

        foreach ($countries as $country) {
            // Vary risk score (-2 to +2)
            $scoreDiff = rand(-2, 2);
            $newScore = max(1, min(100, $country->risk_score + $scoreDiff));

            // Dynamically assign severity based on new risk score
            $newSeverity = 'info';
            if ($newScore >= 80) {
                $newSeverity = 'critical';
            } elseif ($newScore >= 40) {
                $newSeverity = 'warning';
            }

            // Fluctuate inflation rate
            $infVal = (float) str_replace('%', '', $country->inflation_rate);
            $infDiff = (rand(-5, 5) / 10.0); // -0.5% to +0.5%
            $newInflation = max(0.1, $infVal + $infDiff) . '%';

            $country->update([
                'risk_score' => $newScore,
                'severity' => $newSeverity,
                'inflation_rate' => $newInflation,
            ]);
        }

        $this->info('Country risk and economic indicators updated successfully.');
        return Command::SUCCESS;
    }
}
