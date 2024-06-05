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
            $table->decimal('latitude', 11, 8)->default(0)->change();
            $table->decimal('longitude', 11, 8)->default(0)->change();
            $table->date('date_installed')->nullable()->after('address');
            $table->tinyInteger('warranty')->after('date_installed');
            $table->string('features')->after('warranty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->decimal('latitude', 11, 8)->nullable()->change();
            $table->decimal('longitude', 11, 8)->nullable()->change();
            $table->dropColumn('date_installed');
            $table->dropColumn('warranty');
            $table->dropColumn('features');
        });
    }
};
