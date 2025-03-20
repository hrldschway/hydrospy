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
    Schema::create('water_data', function (Blueprint $table) {
      $table->id();
      $table->foreignId('sensor_log_id');
      $table->boolean('level_one')->default(false);
      $table->boolean('level_two')->default(false);
      $table->boolean('level_three')->default(false);
      $table->boolean('level_four')->default(false);
      $table->boolean('level_five')->default(false);
      $table->boolean('level_six')->default(false);
      $table->timestamps();

      $table->foreign('sensor_log_id')->references('id')->on('sensor_logs')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('water_data');
  }
};
