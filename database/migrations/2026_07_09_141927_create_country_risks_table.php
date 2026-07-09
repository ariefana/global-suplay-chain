<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('country_risks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 5);
            $table->string('region');
            $table->integer('risk_score');
            $table->string('severity');
            $table->string('gdp_growth');
            $table->string('inflation_rate');
            $table->string('currency');
            $table->text('geopolitical_status');
            $table->text('logistics_risk');
            $table->double('lat');
            $table->double('lng');
            
            // Detailed Analysis fields
            $table->string('credit_rating');
            $table->string('stability_index');
            $table->string('currency_volatility');
            $table->json('ports_list');
            $table->string('waiting_time');
            $table->string('tariff_info');
            $table->text('mitigation_strategy');
            $table->json('gdp_history');
            $table->json('inflation_history');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_risks');
    }
};
