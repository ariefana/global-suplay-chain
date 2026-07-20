<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\WeatherAlert;
use Illuminate\Support\Facades\Http;

#[Signature('weather:update')]
#[Description('Fetch real-time weather alerts data from Open-Meteo API')]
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
            try {
                $response = Http::get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $alert->lat,
                    'longitude' => $alert->lng,
                    'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code',
                    'daily' => 'temperature_2m_max,weather_code',
                    'timezone' => 'auto'
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $current = $data['current'];
                    $daily = $data['daily'];

                    $temp = round($current['temperature_2m']);
                    $windSpeed = round($current['wind_speed_10m']);
                    $humidity = round($current['relative_humidity_2m']);
                    $weatherCode = $current['weather_code'];

                    $weatherInfo = $this->mapWeatherCode($weatherCode);
                    $severity = $weatherInfo['severity'];
                    $status = $weatherInfo['status'];
                    $type = $weatherInfo['type'];
                    $condition = $weatherInfo['condition'];

                    // Override severity if wind speed is extremely high
                    if ($windSpeed > 75) {
                        $severity = 'critical';
                        $status = 'Pelabuhan Tutup Sementara';
                        $type = 'Hurricane';
                    } elseif ($windSpeed > 45) {
                        $severity = 'warning';
                        $status = 'Navigasi Kecepatan Rendah';
                        $type = 'Storm';
                    }

                    // Build 3 days forecast
                    $forecastData = [];
                    $days = ['Besok', 'Lusa', 'Hari 3'];
                    for ($i = 1; $i <= 3; $i++) {
                        if (isset($daily['time'][$i])) {
                            $dayName = $days[$i - 1];
                            $tempMax = round($daily['temperature_2m_max'][$i]);
                            $wCode = $daily['weather_code'][$i];
                            $wInfo = $this->mapWeatherCode($wCode);
                            $forecastData[] = [
                                'day' => $dayName,
                                'temp' => (int) $tempMax,
                                'condition' => $wInfo['condition']
                            ];
                        }
                    }

                    $alert->update([
                        'temp' => $temp,
                        'wind_speed' => $windSpeed,
                        'humidity' => $humidity,
                        'severity' => $severity,
                        'status' => $status,
                        'type' => $type,
                        'description' => "Kondisi terkini terpantau {$condition} dengan suhu {$temp}°C dan kecepatan angin {$windSpeed} km/jam.",
                        'forecast' => $forecastData
                    ]);

                    $this->info("Successfully updated weather for {$alert->location}");
                } else {
                    $this->error("Failed to update weather for {$alert->location}: HTTP Error");
                }
            } catch (\Exception $e) {
                $this->error("Failed to update weather for {$alert->location}: " . $e->getMessage());
            }
        }

        \App\Models\NotificationPreference::updateOrCreate(
            ['key' => 'last_sync_weather'],
            ['value' => \Carbon\Carbon::now()->toDateTimeString()]
        );

        $this->info('Weather data updated successfully.');
        return Command::SUCCESS;
    }

    /**
     * Map WMO Weather Codes to app states.
     */
    private function mapWeatherCode($code)
    {
        switch ($code) {
            case 0:
                return ['condition' => 'Cerah', 'type' => 'Sunny', 'severity' => 'info', 'status' => 'Operasional Normal'];
            case 1:
            case 2:
            case 3:
                return ['condition' => 'Cerah Berawan', 'type' => 'Cloudy', 'severity' => 'info', 'status' => 'Operasional Normal'];
            case 45:
            case 48:
                return ['condition' => 'Kabut Tebal', 'type' => 'Fog', 'severity' => 'warning', 'status' => 'Penundaan Bongkar Muat'];
            case 51:
            case 53:
            case 55:
                return ['condition' => 'Gerimis', 'type' => 'Rain', 'severity' => 'info', 'status' => 'Operasional Normal'];
            case 61:
            case 63:
            case 65:
            case 80:
            case 81:
            case 82:
                return ['condition' => 'Hujan Deras', 'type' => 'Rain', 'severity' => 'warning', 'status' => 'Normal dengan Peringatan'];
            case 71:
            case 73:
            case 75:
                return ['condition' => 'Salju', 'type' => 'Snow', 'severity' => 'warning', 'status' => 'Normal dengan Peringatan'];
            case 95:
            case 96:
            case 99:
                return ['condition' => 'Hujan Badai', 'type' => 'Typhoon', 'severity' => 'critical', 'status' => 'Operasional Terbatas'];
            default:
                return ['condition' => 'Berawan', 'type' => 'Cloudy', 'severity' => 'info', 'status' => 'Operasional Normal'];
        }
    }
}
