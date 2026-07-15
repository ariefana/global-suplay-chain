<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Alert;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AlertCenterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed database before each test
        $this->seed(\Database\Seeders\AlertSeeder::class);
    }

    /**
     * Test if the Alert and Decision Center page renders successfully.
     */
    public function test_alert_center_page_renders_successfully(): void
    {
        $response = $this->get('/alert-center');

        $response->assertStatus(200);
        $response->assertSee('Pusat Peringatan & Keputusan');
        $response->assertSee('Total Aktif');
        $response->assertSee('Pusat Simulasi Keputusan');
        
        // Assert specific mock alerts are rendered in the HTML feed
        $response->assertSee('Topan Tropis melanda Laut Cina Selatan');
        $response->assertSee('Eskalasi Konflik Militer Terusan Suez');
        $response->assertSee('Lonjakan Kurs USD Terhadap IDR');
    }

    /**
     * Test if the API alerts list returns correct JSON structure.
     */
    public function test_api_get_alerts_list(): void
    {
        $response = $this->getJson('/api/alerts');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'category',
                'category_label',
                'icon',
                'severity',
                'title',
                'location',
                'description',
                'mitigation',
                'status',
                'created_at',
                'updated_at'
            ]
        ]);
        
        // Test filtering by category
        $filterResponse = $this->getJson('/api/alerts?category=cuaca');
        $filterResponse->assertStatus(200);
        $filterResponse->assertJsonCount(2); // Topan CNSHA and Kabut DEHAM
    }

    /**
     * Test if the API single alert details returns correct JSON structure.
     */
    public function test_api_get_single_alert(): void
    {
        $alert = Alert::first();
        $response = $this->getJson("/api/alerts/{$alert->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $alert->id,
            'title' => $alert->title
        ]);
    }

    /**
     * Test if mitigating an alert updates its database status.
     */
    public function test_api_mitigate_alert(): void
    {
        $alert = Alert::where('status', 'active')->first();
        
        $response = $this->postJson("/api/alerts/{$alert->id}/mitigate");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true
        ]);

        $this->assertDatabaseHas('alerts', [
            'id' => $alert->id,
            'status' => 'resolved'
        ]);
    }

    /**
     * Test if the API daily summary returns correct risk calculation and JSON structure.
     */
    public function test_api_get_daily_summary(): void
    {
        $response = $this->getJson('/api/alerts/daily-summary');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'score',
            'status',
            'trend',
            'critical_count',
            'warning_count',
            'info_count',
            'total_active',
            'highlights'
        ]);
        
        // With 5 seeded active alerts (2 critical, 2 warning, 1 info):
        // base (20) + 2*20 + 2*10 + 1*5 = 85 (capped at 100)
        $response->assertJsonFragment([
            'score' => 85,
            'status' => 'Status Operasi Kritis',
            'total_active' => 5
        ]);
    }

    /**
     * Test if the API recommendations endpoint returns correct JSON structure and applies basic driver decision logic.
     */
    public function test_api_get_recommendations(): void
    {
        $alert = Alert::first();
        
        // Test default driver (cost)
        $response = $this->getJson("/api/alerts/{$alert->id}/recommendations?driver=cost");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'alert_id',
                'option_label',
                'title',
                'cost',
                'cost_pct',
                'time',
                'time_pct',
                'risk',
                'risk_pct',
                'description',
                'recommended'
            ]
        ]);
        
        // Assert that the cheapest option is flagged as recommended
        $cheapest = $alert->recommendations()->orderBy('cost', 'asc')->first();
        $response->assertJsonFragment([
            'option_label' => $cheapest->option_label,
            'recommended' => true
        ]);
    }

    /**
     * Test if applying a specific recommendation resolves the alert and updates options status.
     */
    public function test_api_apply_recommendation(): void
    {
        $alert = Alert::first();
        $recommendation = $alert->recommendations()->first();

        $response = $this->postJson("/api/recommendations/{$recommendation->id}/apply");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true
        ]);

        $this->assertDatabaseHas('recommendations', [
            'id' => $recommendation->id,
            'status' => 'applied'
        ]);

        $this->assertDatabaseHas('alerts', [
            'id' => $alert->id,
            'status' => 'resolved'
        ]);
    }

    /**
     * Test if dismissing a specific recommendation updates its status.
     */
    public function test_api_dismiss_recommendation(): void
    {
        $alert = Alert::first();
        $recommendation = $alert->recommendations()->first();

        $response = $this->postJson("/api/recommendations/{$recommendation->id}/dismiss");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'success' => true
        ]);

        $this->assertDatabaseHas('recommendations', [
            'id' => $recommendation->id,
            'status' => 'dismissed'
        ]);
    }

    /**
     * Test if reading notification settings returns default settings.
     */
    public function test_api_get_notification_settings(): void
    {
        $response = $this->getJson('/api/alerts/settings');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'notify_email' => '1',
            'threshold_wind' => '35'
        ]);
    }

    /**
     * Test if saving notification settings persists changes to the database.
     */
    public function test_api_save_notification_settings(): void
    {
        $response = $this->postJson('/api/alerts/settings', [
            'notify_email' => '0',
            'threshold_wind' => '50'
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'notify_email' => '0',
            'threshold_wind' => '50'
        ]);

        $this->assertDatabaseHas('notification_preferences', [
            'key' => 'notify_email',
            'value' => '0'
        ]);

        $this->assertDatabaseHas('notification_preferences', [
            'key' => 'threshold_wind',
            'value' => '50'
        ]);
    }
}
