<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortMonitoringApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if the ports list API endpoint returns all ports from the database.
     */
    public function test_ports_api_returns_all_ports_list(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // Hit API
        $response = $this->getJson('/api/ports');

        // Assert 200 OK and count of elements is 9
        $response->assertStatus(200);
        $response->assertJsonCount(9);

        // Assert JSON structure
        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'code',
                'country_code',
                'country_name',
                'status',
                'severity',
                'waiting_time',
                'operating_capacity',
                'waiting_ships',
                'shipping_lines',
                'lat',
                'lng',
                'history'
            ]
        ]);

        // Verify specific port values
        $response->assertJsonFragment(['code' => 'CNSHA', 'name' => 'Shanghai Port']);
        $response->assertJsonFragment(['code' => 'SGSIN', 'name' => 'Singapore Port']);
    }

    /**
     * Test if the port congestion API endpoint returns status and waiting metrics.
     */
    public function test_ports_congestion_api_returns_status_and_waiting_metrics(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // Hit API
        $response = $this->getJson('/api/ports/congestion');

        // Assert 200 OK and count
        $response->assertStatus(200);
        $response->assertJsonCount(9);

        // Assert JSON structure
        $response->assertJsonStructure([
            '*' => [
                'code',
                'name',
                'status',
                'severity',
                'waiting_time',
                'waiting_ships',
                'operating_capacity'
            ]
        ]);

        // Assert specific fragment
        $response->assertJsonFragment([
            'code' => 'EGPSD',
            'status' => 'Kritis',
            'severity' => 'critical',
            'waiting_time' => 4.8
        ]);
    }

    /**
     * Test port infrastructure API endpoint.
     */
    public function test_ports_infrastructure_api_returns_details_or_errors(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // 1. Success case with code=CNSHA
        $response = $this->getJson('/api/ports/infrastructure?code=CNSHA');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'port' => [
                'code',
                'name',
                'country_name',
                'status',
                'severity'
            ],
            'infrastructure' => [
                'id',
                'port_code',
                'berths',
                'max_draft',
                'area',
                'cranes',
                'loading_delay',
                'customs_delay',
                'quarantine_delay'
            ]
        ]);

        $response->assertJsonFragment(['code' => 'CNSHA', 'name' => 'Shanghai Port']);
        $response->assertJsonFragment(['port_code' => 'CNSHA', 'berths' => 125, 'max_draft' => 16.5]);

        // 2. Error case missing code query param
        $responseMissing = $this->getJson('/api/ports/infrastructure');
        $responseMissing->assertStatus(400);
        $responseMissing->assertJsonFragment(['error' => 'Port code is required']);

        // 3. Error case with invalid/non-existent code
        $responseInvalid = $this->getJson('/api/ports/infrastructure?code=XYZ');
        $responseInvalid->assertStatus(404);
        $responseInvalid->assertJsonFragment(['error' => 'Port not found']);
    }

    /**
     * Test port routes API endpoint.
     */
    public function test_ports_routes_api_returns_estimations(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // Hit API
        $response = $this->getJson('/api/ports/routes');
        $response->assertStatus(200);
        $response->assertJsonCount(5);

        // Assert JSON structure
        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'ports',
                'coords',
                'estimation' => [
                    'base_transit_days',
                    'congestion_delay_days',
                    'total_estimated_days'
                ]
            ]
        ]);

        // Assert specific estimation details
        $response->assertJsonFragment([
            'name' => 'Rute Trans-Pasifik (Shanghai - Los Angeles)',
            'ports' => ['CNSHA', 'USLAX'],
            'estimation' => [
                'base_transit_days' => 14,
                'congestion_delay_days' => 5.9,
                'total_estimated_days' => 19.9
            ]
        ]);
    }

    /**
     * Test port SSE stream endpoint.
     */
    public function test_ports_stream_api_pushes_sse_updates(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // Get StreamedResponse
        $response = $this->get('/api/ports/stream');

        // Assert 200 OK and headers
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/event-stream; charset=UTF-8');
        $response->assertHeader('Cache-Control', 'no-cache, private');

        // Assert Symfony StreamedResponse instance
        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\StreamedResponse::class, $response->baseResponse);
    }
}
