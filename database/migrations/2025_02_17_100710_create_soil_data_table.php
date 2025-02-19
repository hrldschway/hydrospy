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
    Schema::create('soil_data', function (Blueprint $table) {
      $table->id();
      $table->foreignId('weather_data_id');
      $table->float('moisture')->nullable();
      $table->string('status')->nullable();
      $table->string('condition')->nullable();
      $table->string('recommendation')->nullable();
      $table->timestamps();

      $table->foreign('weather_data_id')->references('id')->on('weather_data');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('soil_data');
  }
};
