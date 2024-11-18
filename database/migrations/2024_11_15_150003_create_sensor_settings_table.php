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
        Schema::create('sensor_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sensor_id');
            $table->decimal('water_level')->nullable();
            $table->decimal('wind_speed_kph')->nullable();
            $table->decimal('gust_kph')->nullable();
            $table->decimal('rainfall_mm')->nullable();
            $table->decimal('soil_moisture')->nullable();
            $table->decimal('temperature')->nullable();
            $table->decimal('humidity')->nullable();
            $table->decimal('barometric_pressure')->nullable();
            $table->decimal('sea_level_pressure')->nullable();
            $table->decimal('vapor_pressure')->nullable();
            $table->decimal('pressure_trend')->nullable();
            $table->decimal('lightning_distance_km')->nullable();
            $table->decimal('lightning_event_count')->nullable();
            $table->decimal('solar_radiation')->nullable();
            $table->decimal('heat_index')->nullable();
            $table->timestamps();

            $table->foreign('sensor_id')->references('id')->on('sensors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_settings');
    }
};
