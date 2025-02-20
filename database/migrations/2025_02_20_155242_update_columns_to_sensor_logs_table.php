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
            $table->decimal('irradiance_wm2')->nullable()->after('solar_radiation');
            $table->renameColumn('uv_radiation', 'uv_index');
            $table->decimal('uva')->nullable()->after('uv_radiation');
            $table->decimal('uvb')->nullable()->after('uva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->renameColumn('uv_index', 'uv_radiation');
            $table->dropColumn('irradiance_wm2', 'uva', 'uvb');
        });
    }
};
