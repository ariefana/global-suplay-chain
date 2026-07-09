<?php

namespace Tests\Feature;

use Tests\TestCase;

class CountryRiskTest extends TestCase
{
    /**
     * Test if the country risk dashboard renders successfully.
     */
    public function test_country_risk_dashboard_renders_successfully(): void
    {
        // Hit the route
        $response = $this->get('/country-risk');

        // Assert 200 OK
        $response->assertStatus(200);

        // Assert it uses country_risk view
        $response->assertViewIs('country_risk');

        // Assert it displays mock country names in the HTML
        $response->assertSee('Mesir');
        $response->assertSee('Tiongkok');
        $response->assertSee('Amerika Serikat');
    }
}
