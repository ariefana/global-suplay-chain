<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\WeatherAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

class WeatherApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if the weather alerts API returns correct database records.
     */
    public function test_it_returns_all_weather_alerts_via_api(): void
    {
        // Run seed
        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        // Call the API endpoint
        $response = $this->getJson('/api/weather/alerts');

        // Assert response status and JSON structure
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data' => [
                '*' => [
                    'id',
                    'location',
                    'lat',
                    'lng',
                    'type',
                    'title',
                    'severity',
                    'temp',
                    'wind_speed',
                    'humidity',
                    'status',
                    'description',
                    'forecast',
                ]
            ]
        ]);

        $this->assertCount(9, $response->json('data'));
    }

    /**
     * Test if the weather alerts search API filters records correctly.
     */
    public function test_it_filters_weather_alerts_by_query(): void
    {
        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        // Search for "Shanghai"
        $response = $this->getJson('/api/weather/search?q=Shanghai');
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Pelabuhan Shanghai, Tiongkok', $response->json('data.0.location'));

        // Search for "Badai" (matches "Badai Musim Dingin", "Badai Tropis", and "Badai Pasir")
        $responseBadai = $this->getJson('/api/weather/search?q=Badai');
        $responseBadai->assertStatus(200);
        $this->assertCount(3, $responseBadai->json('data'));
    }

    /**
     * Test if the details API returns correct data based on coordinates.
     */
    public function test_it_returns_weather_details_by_coordinates(): void
    {
        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        // Pelabuhan Rotterdam: lat 51.9244, lng 4.4777
        $response = $this->getJson('/api/weather/detail?lat=51.9244&lng=4.4777');
        
        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');
        $response->assertJsonPath('data.location', 'Pelabuhan Rotterdam, Belanda');
        $response->assertJsonPath('data.title', 'Badai Musim Dingin "Eunice"');
    }

    /**
     * Test if it returns 404 for coordinates with no alerts.
     */
    public function test_it_returns_404_for_unmatched_coordinates(): void
    {
        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        // Empty location: lat 0, lng 0
        $response = $this->getJson('/api/weather/detail?lat=0&lng=0');
        
        $response->assertStatus(404);
        $response->assertJsonPath('status', 'error');
    }

    /**
     * Test if it returns 400 when coordinates parameters are missing.
     */
    public function test_it_returns_400_for_missing_coordinates(): void
    {
        $response = $this->getJson('/api/weather/detail');
        
        $response->assertStatus(400);
        $response->assertJsonPath('status', 'error');
    }

    /**
     * Test if the custom artisan command weather:update changes weather data.
     */
    public function test_artisan_command_updates_weather_data(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 25.5,
                    'relative_humidity_2m' => 80,
                    'wind_speed_10m' => 20.0,
                    'weather_code' => 3
                ],
                'daily' => [
                    'time' => ['2026-07-15', '2026-07-16', '2026-07-17', '2026-07-18'],
                    'temperature_2m_max' => [26, 27, 28, 29],
                    'weather_code' => [3, 3, 3, 3]
                ]
            ], 200)
        ]);

        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        $shanghaiAlert = WeatherAlert::where('location', 'like', '%Shanghai%')->first();
        $initialTime = $shanghaiAlert->updated_at->toDateTimeString();

        // Travel 5 seconds into the future
        $this->travel(5)->seconds();

        // Run command
        $this->artisan('weather:update')->assertSuccessful();

        // Refresh model from database
        $shanghaiAlert->refresh();

        // Verify that the record timestamp was updated, indicating a database save occurred
        $this->assertNotEquals(
            $initialTime, 
            $shanghaiAlert->updated_at->toDateTimeString()
        );
    }
}
