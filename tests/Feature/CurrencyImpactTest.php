<?php

namespace Tests\Feature;

use Tests\TestCase;

class CurrencyImpactTest extends TestCase
{
    /**
     * Test if the currency impact dashboard renders successfully.
     */
    public function test_currency_impact_dashboard_renders_successfully(): void
    {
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
}
