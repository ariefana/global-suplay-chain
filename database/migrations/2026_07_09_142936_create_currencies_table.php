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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique();
            $table->string('name');
            $table->string('symbol', 5);
            $table->double('rate');
            $table->double('change');
            $table->double('volatility_buffer');
            $table->timestamps();
        });

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code', 5);
            $table->double('rate');
            $table->date('recorded_date');
            $table->timestamps();

            $table->foreign('currency_code')->references('code')->on('currencies')->onDelete('cascade');
        });

        Schema::create('rate_thresholds', function (Blueprint $table) {
            $table->id();
            $table->double('threshold');
            $table->boolean('email_alerts')->default(true);
            $table->boolean('telegram_alerts')->default(true);
            $table->timestamps();
        });

        Schema::create('currency_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code', 5);
            $table->double('change');
            $table->string('message');
            $table->timestamp('triggered_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_notifications');
        Schema::dropIfExists('rate_thresholds');
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('currencies');
    }
};
