<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login page renders successfully.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login Administrator');
    }

    /**
     * Test user cannot login with invalid credentials.
     */
    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Test admin can login with valid credentials.
     */
    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@globalrisk.com',
            'password' => Hash::make('adminpassword')
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@globalrisk.com',
            'password' => 'adminpassword'
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test guest cannot access admin dashboard.
     */
    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated admin can access admin dashboard.
     */
    public function test_authenticated_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@globalrisk.com',
            'password' => Hash::make('adminpassword')
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('API Control');
    }

    /**
     * Test admin can trigger sync successfully.
     */
    public function test_authenticated_admin_can_trigger_sync(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 25.0,
                    'relative_humidity_2m' => 80,
                    'wind_speed_10m' => 15.0,
                    'weather_code' => 3
                ],
                'daily' => [
                    'time' => ['2026-07-21', '2026-07-22', '2026-07-23'],
                    'temperature_2m_max' => [26.0, 27.0, 28.0],
                    'weather_code' => [3, 3, 3]
                ]
            ], 200)
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@globalrisk.com',
            'password' => Hash::make('adminpassword')
        ]);

        // Seed ports and weather alerts to ensure the command works
        $this->seed(\Database\Seeders\WeatherAlertSeeder::class);

        $response = $this->actingAs($admin)->postJson('/admin/sync/weather');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        $response->assertJsonStructure(['success', 'last_sync', 'message']);
    }
}
