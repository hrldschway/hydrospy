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
    Schema::create('pressure_data', function (Blueprint $table) {
      $table->id();
      $table->foreignId('weather_data_id');
      $table->float('barometric')->nullable();
      $table->float('sea_level')->nullable();
      $table->float('altitude')->nullable();
      $table->float('vapor')->nullable();
      $table->timestamps();

      $table->foreign('weather_data_id')->references('id')->on('weather_data');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('pressure_data');
  }
};
