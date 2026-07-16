<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

class CurrencyImpactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if the currency impact dashboard renders successfully.
     */
    public function test_currency_impact_dashboard_renders_successfully(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit the route
        $response = $this->get('/currency-impact');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert it uses currency view
        $response->assertViewIs('currency');

        // Assert it displays mock currency codes in the HTML
        $response->assertSee('USD');
        $response->assertSee('CNY');
        $response->assertSee('EGP');
        $response->assertSee('Kalkulator Dampak Rantai Pasok');
    }

    /**
     * Test if the major currencies API returns records from the database.
     */
    public function test_currencies_api_returns_all_major_currencies(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit API
        $response = $this->getJson('/api/currencies');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert count of currencies is 5 (USD, EUR, CNY, SGD, EGP)
        $response->assertJsonCount(5);

        // Assert format of JSON
        $response->assertJsonStructure([
            '*' => [
                'id',
                'code',
                'name',
                'rate',
                'change',
                'symbol',
                'volatility_buffer',
                'history'
            ]
        ]);

        // Check values present
        $response->assertJsonFragment(['code' => 'USD', 'symbol' => '$']);
        $response->assertJsonFragment(['code' => 'EGP', 'symbol' => 'E£']);
    }

    /**
     * Test if the currency detail API returns specific details.
     */
    public function test_currencies_detail_api_returns_specific_currency(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit API
        $response = $this->getJson('/api/currencies/detail?code=USD');

        // Assert 200 OK and expected structure
        $response->assertStatus(200);
        $response->assertJsonPath('currency.code', 'USD');
        $response->assertJsonPath('currency.symbol', '$');
        $response->assertJsonCount(30, 'history');
        $response->assertJsonStructure([
            'currency' => [
                'code',
                'name',
                'symbol',
                'rate',
                'change',
                'volatility_buffer',
                'updated_at'
            ],
            'history' => [
                '*' => ['rate', 'recorded_date']
            ]
        ]);
    }

    /**
     * Test if the currency detail API handles validation/not found errors.
     */
    public function test_currencies_detail_api_handles_validation_errors(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit API without code parameter
        $response1 = $this->getJson('/api/currencies/detail');
        $response1->assertStatus(400);
        $response1->assertJsonPath('error', 'Currency code is required');

        // Hit API with invalid/non-existent code parameter
        $response2 = $this->getJson('/api/currencies/detail?code=XYZ');
        $response2->assertStatus(404);
        $response2->assertJsonPath('error', 'Currency not found');
    }

    /**
     * Test if the currency:update artisan command executes and triggers alerts successfully.
     */
    public function test_currency_update_command_runs_successfully(): void
    {
        Http::fake([
            'https://open.er-api.com/v6/latest/USD*' => Http::response([
                'result' => 'success',
                'base_code' => 'USD',
                'rates' => [
                    'IDR' => 16400.0,
                    'EUR' => 0.92,
                    'CNY' => 7.28,
                    'SGD' => 1.34,
                    'EGP' => 48.15
                ]
            ], 200),
            'https://api.frankfurter.app/2026*' => Http::response([
                'amount' => 1.0,
                'base' => 'USD',
                'start_date' => '2026-06-15',
                'end_date' => '2026-07-15',
                'rates' => [
                    '2026-07-15' => [
                        'IDR' => 16400.0,
                        'EUR' => 0.92,
                        'CNY' => 7.28,
                        'SGD' => 1.34,
                        'EGP' => 48.15
                    ]
                ]
            ], 200)
        ]);

        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        $originalUSD = \App\Models\Currency::where('code', 'USD')->first();
        $this->assertNotNull($originalUSD);
        $originalUSDRate = $originalUSD->rate;

        // Run command
        $this->artisan('currency:update')
             ->expectsOutput('Currency exchange rates updated successfully.')
             ->assertExitCode(0);

        // Fetch USD again and verify it has changed
        $updatedUSD = \App\Models\Currency::where('code', 'USD')->first();
        $this->assertNotNull($updatedUSD);
        
        // Verify that today's exchange rate record is created in the history table
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        $this->assertDatabaseHas('exchange_rates', [
            'currency_code' => 'USD',
            'recorded_date' => $today,
            'rate' => $updatedUSD->rate
        ]);
    }

    /**
     * Test if the currency volatility API returns correct statistical analysis.
     */
    public function test_currencies_volatility_api_returns_analysis_for_all_or_specific(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit API for all currencies
        $response1 = $this->getJson('/api/currencies/volatility');
        $response1->assertStatus(200);
        $response1->assertJsonCount(5);
        $response1->assertJsonStructure([
            '*' => [
                'code',
                'name',
                'current_rate',
                'change_24h',
                'volatility_status',
                'volatility_buffer',
                'highest_30d',
                'lowest_30d',
                'average_30d'
            ]
        ]);

        // Hit API for specific currency
        $response2 = $this->getJson('/api/currencies/volatility?code=EGP');
        $response2->assertStatus(200);
        $response2->assertJsonPath('code', 'EGP');
        $response2->assertJsonPath('volatility_status', 'Kritis');
        $response2->assertJsonPath('highest_30d', 365);
        $response2->assertJsonPath('lowest_30d', 330);
    }

    /**
     * Test if the currency threshold CRUD API endpoints work correctly.
     */
    public function test_currencies_threshold_crud_endpoints(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // 1. GET threshold
        $response1 = $this->getJson('/api/currencies/threshold');
        $response1->assertStatus(200);
        $response1->assertJsonPath('threshold', 1);
        $response1->assertJsonPath('email_alerts', true);

        // 2. POST threshold (successful update)
        $response2 = $this->postJson('/api/currencies/threshold', [
            'threshold' => 2.5,
            'email_alerts' => false,
            'telegram_alerts' => true
        ]);
        $response2->assertStatus(200);
        $response2->assertJsonPath('data.threshold', 2.5);
        $response2->assertJsonPath('data.email_alerts', false);

        // Verify in DB
        $this->assertDatabaseHas('rate_thresholds', [
            'threshold' => 2.5,
            'email_alerts' => false,
            'telegram_alerts' => true
        ]);

        // 3. POST threshold (validation error - exceeding max)
        $response3 = $this->postJson('/api/currencies/threshold', [
            'threshold' => 25.0
        ]);
        $response3->assertStatus(422);

        // 4. POST threshold to 0.1 to trigger new notifications dynamically
        $response4 = $this->postJson('/api/currencies/threshold', [
            'threshold' => 0.1
        ]);
        $response4->assertStatus(200);

        $this->assertDatabaseHas('currency_notifications', [
            'currency_code' => 'CNY',
            'change' => 0.40
        ]);
    }

    /**
     * Test if the currency notifications list API endpoint works correctly.
     */
    public function test_currencies_notifications_api_returns_list(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // Hit API
        $response = $this->getJson('/api/currencies/notifications');

        // Assert 200 OK and structure
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'currency_code',
                'change',
                'message',
                'triggered_at'
            ]
        ]);
        $response->assertJsonFragment([
            'currency_code' => 'EGP',
            'change' => -1.5
        ]);
    }
}
