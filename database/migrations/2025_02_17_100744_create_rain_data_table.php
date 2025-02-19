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
    Schema::create('rain_data', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('weather_data_id');
      $table->float('mm')->nullable();
      $table->timestamps();

      $table->foreign('weather_data_id')->references('id')->on('weather_data');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('rain_data');
  }
};
