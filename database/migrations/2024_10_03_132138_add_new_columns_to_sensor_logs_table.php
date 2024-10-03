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
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->decimal('wind_direction_degrees')->nullable()->after('water_level');
            $table->string('wind_direction_label')->nullable()->after('wind_direction_degrees');
            $table->decimal('wind_speed_kph')->nullable()->after('wind_direction_label');
            $table->string('wind_speed_label')->nullable()->after('wind_speed_kph');
            $table->decimal('gust_kph')->nullable()->after('wind_speed_label');
            $table->decimal('rainfall_mm')->nullable()->after('gust_kph');
            $table->string('rainfall_label')->nullable()->after('rainfall_mm');
            $table->decimal('soil_moisture')->nullable()->after('rainfall_label');
            $table->decimal('temperature')->nullable()->after('soil_moisture');
            $table->decimal('humidity')->nullable()->after('temperature');
            $table->decimal('barometric_pressure')->nullable()->after('humidity');
            $table->decimal('sea_level_pressure')->nullable()->after('barometric_pressure');
            $table->decimal('vapor_pressure')->nullable()->after('sea_level_pressure');
            $table->decimal('pressure_trend')->nullable()->after('vapor_pressure');
            $table->decimal('lightning_distance_km')->nullable()->after('pressure_trend');
            $table->decimal('lightning_event_count')->nullable()->after('lightning_distance_km');
            $table->decimal('solar_radiation')->nullable()->after('lightning_event_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->dropColumn(
                'wind_direction_degrees',
                'wind_direction_label',
                'wind_speed_kph',
                'wind_speed_label',
                'gust_kph',
                'rainfall_mm',
                'rainfall_label',
                'soil_moisture',
                'temperature',
                'humidity',
                'barometric_pressure',
                'sea_level_pressure',
                'vapor_pressure',
                'pressure_trend',
                'lightning_distance_km',
                'lightning_event_count',
                'solar_radiation'
            );
        });
    }
};
