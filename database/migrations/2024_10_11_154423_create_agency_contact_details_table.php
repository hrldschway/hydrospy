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
    Schema::create('agency_contact_details', function (Blueprint $table) {
      $table->id();
      $table->foreignId('agency_id');
      $table->string('type');
      $table->string('detail');
      $table->timestamps();

      $table->foreign('agency_id')->references('id')->on('agencies')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('agency_contact_details');
  }
};
