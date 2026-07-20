<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@globalrisk.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('adminpassword'),
            ]
        );

        $this->call(WeatherAlertSeeder::class);
        $this->call(CountryRiskSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(PortSeeder::class);
        $this->call(AlertSeeder::class);
    }
}
