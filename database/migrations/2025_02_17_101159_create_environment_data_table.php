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
    Schema::create('environment_data', function (Blueprint $table) {
      $table->id();
      $table->foreignId('weather_data_id');
      $table->float('temperature')->nullable();
      $table->float('humidity')->nullable();
      $table->float('heat_index')->nullable();
      $table->timestamps();

      $table->foreign('weather_data_id')->references('id')->on('weather_data');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('environment_data');
  }
};
