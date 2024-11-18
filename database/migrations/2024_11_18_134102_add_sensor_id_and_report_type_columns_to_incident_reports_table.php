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
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->text('media')->nullable()->change();
            $table->unsignedBigInteger('sensor_id')->nullable()->after('user_id');
            $table->string('report_type')->nullable()->after('report_type_id');

            $table->foreign('sensor_id')->references('id')->on('sensors')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
            $table->text('media')->change();
            $table->dropForeign(['sensor_id']);
            $table->dropColumn('sensor_id', 'report_type');
        });
    }
};
