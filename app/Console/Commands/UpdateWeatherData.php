<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\WeatherAlert;

#[Signature('weather:update')]
#[Description('Simulate updating global ports weather alerts data')]
class UpdateWeatherData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $alerts = WeatherAlert::all();

        if ($alerts->isEmpty()) {
            $this->warn('No weather alerts found in the database to update.');
            return Command::SUCCESS;
        }

        foreach ($alerts as $alert) {
            // Randomly vary temperature (-2 to +2 degrees Celsius)
            $tempDiff = rand(-2, 2);
            $newTemp = $alert->temp + $tempDiff;

            // Randomly vary wind speed (-10 to +10 km/h)
            $windDiff = rand(-10, 10);
            $newWindSpeed = max(0, $alert->wind_speed + $windDiff);

            $alert->update([
                'temp' => $newTemp,
                'wind_speed' => $newWindSpeed,
            ]);
        }

        $this->info('Weather data updated successfully.');
        return Command::SUCCESS;
    }
}
