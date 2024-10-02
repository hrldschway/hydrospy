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
        Schema::table('sensors', function (Blueprint $table) {
            $table->unsignedBigInteger('sensor_group_id')->nullable()->after('id');

            $table->foreign('sensor_group_id')->references('id')->on('sensor_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropForeign(['sensor_group_id']);
            $table->dropColumn('sensor_group_id');
        });
    }
};
