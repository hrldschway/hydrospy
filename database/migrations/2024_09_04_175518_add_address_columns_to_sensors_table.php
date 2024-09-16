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
      $table->dropColumn('municipality', 'address');
      $table->renameColumn('owner', 'end_user');
      $table->after('type', function (Blueprint $table) {
        $table->address();
      });
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('sensors', function (Blueprint $table) {
      $table->dropAddress();
      $table->string('address')->after('type');
      $table->string('municipality')->after('address');
      $table->renameColumn('end_user', 'owner');
    });
  }
};
