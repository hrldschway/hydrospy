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
    Schema::create('sensor_thresholds', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('sensor_id');
      $table->string('label', 50);
      $table->tinyInteger('priority');
      $table->float('threshold_value')->nullable();
      $table->string('unit', 20)->default('meters');
      $table->timestamps();

      $table->foreign('sensor_id')
        ->references('id')
        ->on('sensors')
        ->onDelete('cascade');

      $table->unique(['sensor_id', 'priority']);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('sensor_thresholds');
  }
};
