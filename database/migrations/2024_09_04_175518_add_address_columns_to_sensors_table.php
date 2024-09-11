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
      $table->dropColumn('municipality');
      $table->renameColumn('owner', 'end_user');
      $table->foreignId('barangay_id')->nullable()->after('address');
      $table->foreignId('city_id')->nullable()->after('barangay_id');
      $table->foreignId('province_id')->nullable()->after('city_id');

      $table->foreign('barangay_id')->references('id')
        ->on('barangays')->onDelete('cascade');
      $table->foreign('city_id')->references('id')
        ->on('cities')->onDelete('cascade');
      $table->foreign('province_id')->references('id')
        ->on('provinces')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('sensors', function (Blueprint $table) {
      $table->string('municipality')->after('type');
      $table->renameColumn('end_user', 'owner');
      $table->dropForeign(['barangay_id']);
      $table->dropForeign(['city_id']);
      $table->dropForeign(['province_id']);
      $table->dropColumn('barangay_id');
      $table->dropColumn('city_id');
      $table->dropColumn('province_id');
    });
  }
};
