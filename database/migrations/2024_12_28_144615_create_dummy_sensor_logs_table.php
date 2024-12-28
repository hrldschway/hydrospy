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
        Schema::create('dummy_sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sensor_id');
            $table->text('message');
            $table->timestamp('log_at')->nullable();
            $table->decimal('water_level')->nullable();
            $table->decimal('wind_direction_degrees')->nullable();
            $table->string('wind_direction_label')->nullable();
            $table->decimal('wind_speed_kph')->nullable();
            $table->string('wind_speed_label')->nullable();
            $table->decimal('gust_kph')->nullable();
            $table->decimal('rainfall_mm')->nullable();
            $table->string('rainfall_label')->nullable();
            $table->decimal('precipitation_percentage')->nullable();
            $table->decimal('precipitation_rate_mm_per_hour')->nullable();
            $table->decimal('soil_moisture')->nullable();
            $table->decimal('temperature')->nullable();
            $table->decimal('humidity')->nullable();
            $table->decimal('barometric_pressure')->nullable();
            $table->decimal('sea_level_pressure')->nullable();
            $table->decimal('vapor_pressure')->nullable();
            $table->decimal('lightning_distance_km')->nullable();
            $table->decimal('lightning_event_count')->nullable();
            $table->decimal('solar_radiation')->nullable();
            $table->decimal('heat_index')->nullable();
            $table->boolean('has_checked')->default(0);
            $table->timestamps();

            $table->foreign('sensor_id')->references('id')->on('sensors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dummy_sensor_logs');
    }
};
