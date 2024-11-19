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
        Schema::table('evacuations', function (Blueprint $table) {
            $table->text('photo_url')->nullable()->after('name');
            $table->integer('capacity')->nullable()->after('photo_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evacuations', function (Blueprint $table) {
            $table->dropColumn([
                'photo_url',
                'capacity'
            ]);
        });
    }
};
