<?php

use App\Enums\IncidentReportStatus;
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
            $table->unsignedBigInteger('report_type_id')->nullable()->after('user_id');
            $table->string('status')->default(IncidentReportStatus::IN_PROGRESS)->after('media');
            $table->string('rejection_reason')->nullable()->after('longitude');

            $table->foreign('report_type_id')->references('id')->on('report_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->dropForeign(['report_type_id']);
            $table->dropColumn('rejection_reason');
            $table->dropColumn('status');
            $table->dropColumn('report_type_id');
        });
    }
};
