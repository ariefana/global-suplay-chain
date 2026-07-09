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
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('country_code');
            $table->string('country_name');
            $table->string('status');
            $table->string('severity');
            $table->double('waiting_time', 8, 2);
            $table->integer('operating_capacity');
            $table->integer('waiting_ships');
            $table->json('shipping_lines');
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->json('history');
            $table->timestamps();
        });

        Schema::create('port_infrastructures', function (Blueprint $table) {
            $table->id();
            $table->string('port_code')->unique();
            $table->integer('berths');
            $table->double('max_draft', 8, 2);
            $table->string('area');
            $table->integer('cranes');
            $table->integer('loading_delay');
            $table->integer('customs_delay');
            $table->integer('quarantine_delay');
            $table->timestamps();

            $table->foreign('port_code')
                  ->references('code')
                  ->on('ports')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('port_infrastructures');
        Schema::dropIfExists('ports');
    }
};
