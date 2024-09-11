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
            $table->timestamp('log_at')->after('message');
            $table->decimal('wind_direction')->nullable()->after('log_at');
            $table->decimal('wind_speed')->nullable()->after('wind_direction');
            $table->decimal('rainfall_rate')->nullable()->after('wind_speed');
            $table->decimal('soil_moisture')->nullable()->after('rainfall_rate');
            $table->decimal('temperature')->nullable()->after('soil_moisture');
            $table->decimal('humidity')->nullable()->after('temperature');
            $table->decimal('pressure')->nullable()->after('humidity');
            $table->decimal('lightning_count')->nullable()->after('pressure');
            $table->decimal('lightning_distance')->nullable()->after('lightning_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->dropColumn(
                'log_at', 
                'wind_direction',
                'wind_speed',
                'rainfall_rate',
                'soil_moisture',
                'temperature',
                'humidity',
                'pressure',
                'lightning_count',
                'lightning_distance'
            );
        });
    }
};
