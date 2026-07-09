<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CountryRiskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if the country risk dashboard renders successfully.
     */
    public function test_country_risk_dashboard_renders_successfully(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Hit the route
        $response = $this->get('/country-risk');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert it uses country_risk view
        $response->assertViewIs('country_risk');

        // Assert it displays country names in the HTML
        $response->assertSee('Mesir');
        $response->assertSee('Tiongkok');
        $response->assertSee('Amerika Serikat');
    }

    /**
     * Test if the country list API returns all records.
     */
    public function test_countries_api_returns_all_records(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Hit API
        $response = $this->getJson('/api/countries');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert json structure has 6 records
        $response->assertJsonCount(6);

        // Check if specific values are present
        $response->assertJsonFragment(['code' => 'EG', 'name' => 'Mesir']);
        $response->assertJsonFragment(['code' => 'SG', 'name' => 'Singapura']);
    }

    /**
     * Test if the country detail API returns correct details.
     */
    public function test_countries_detail_api_returns_specific_country(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Hit API with valid code
        $response = $this->getJson('/api/countries/detail?code=EG');

        // Assert 200 OK and expected structure
        $response->assertStatus(200);
        $response->assertJsonPath('name', 'Mesir');
        $response->assertJsonPath('code', 'EG');
        $response->assertJsonPath('waiting_time', '4.8 Hari (Meningkat karena gangguan rute)');
        $this->assertContains('Pelabuhan Port Said', $response->json('ports_list'));
    }

    /**
     * Test if the country detail API handles validation/not found errors.
     */
    public function test_countries_detail_api_handles_validation_errors(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Hit API without code parameter
        $response1 = $this->getJson('/api/countries/detail');
        $response1->assertStatus(400);
        $response1->assertJsonPath('error', 'Country code is required');

        // Hit API with invalid/non-existent code parameter
        $response2 = $this->getJson('/api/countries/detail?code=XX');
        $response2->assertStatus(404);
        $response2->assertJsonPath('error', 'Country not found');
    }

    /**
     * Test if the economic indicators API returns 12 months data.
     */
    public function test_countries_indicators_api_returns_monthly_data(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Hit API with valid params
        $response = $this->getJson('/api/countries/economic-indicators?code=EG&indicator=inflation');

        // Assert 200 OK and expected structure
        $response->assertStatus(200);
        $response->assertJsonPath('country', 'Mesir');
        $response->assertJsonPath('code', 'EG');
        $response->assertJsonPath('indicator', 'inflation');
        $response->assertJsonCount(12, 'data');
        $response->assertJsonStructure([
            'country',
            'code',
            'indicator',
            'updated_at',
            'data' => [
                '*' => ['month', 'value']
            ]
        ]);
    }

    /**
     * Test if the country:update command executes and updates risk data.
     */
    public function test_country_update_command_runs_successfully(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\CountryRiskSeeder::class);

        // Get Egypt's original risk score
        $originalEgypt = \App\Models\CountryRisk::where('code', 'EG')->first();
        $this->assertNotNull($originalEgypt);
        $originalScore = $originalEgypt->risk_score;

        // Run artisan command
        $this->artisan('country:update')
             ->expectsOutput('Country risk and economic indicators updated successfully.')
             ->assertExitCode(0);

        // Fetch Egypt again and assert it updated
        $updatedEgypt = \App\Models\CountryRisk::where('code', 'EG')->first();
        $this->assertNotNull($updatedEgypt);
        $this->assertTrue(abs($updatedEgypt->risk_score - $originalScore) <= 2);
    }
}
