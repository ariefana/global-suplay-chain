<?php

namespace Tests\Feature;

use Tests\TestCase;

use Illuminate\Foundation\Testing\RefreshDatabase;

class PortMonitoringTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if the port monitoring dashboard renders successfully.
     */
    public function test_port_monitoring_dashboard_renders_successfully(): void
    {
        // Seed database
        $this->seed(\Database\Seeders\PortSeeder::class);

        // Hit the route
        $response = $this->get('/port-monitoring');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert it uses ports view
        $response->assertViewIs('ports');

        // Assert it displays mock port details in the HTML
        $response->assertSee('Shanghai Port');
        $response->assertSee('Rotterdam Port');
        $response->assertSee('Port Said');
        $response->assertSee('Status Pelabuhan Logistik');
    }
}
