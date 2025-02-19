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
    Schema::create('wind_data', function (Blueprint $table) {
      $table->id();
      $table->foreignId('weather_data_id');
      $table->float('speed_current_mps')->nullable();
      $table->float('speed_current_kph')->nullable();
      $table->float('gust_max_mps')->nullable();
      $table->float('gust_max_kph')->nullable();
      $table->float('direction_deg')->nullable();
      $table->string('direction_cardinal')->nullable();
      $table->timestamps();

      $table->foreign('weather_data_id')->references('id')->on('weather_data');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('wind_data');
  }
};
