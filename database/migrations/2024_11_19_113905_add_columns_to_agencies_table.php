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
        Schema::table('agencies', function (Blueprint $table) {
            $table->string('contact_number')->nullable()->after('name');
            $table->text('website')->nullable()->after('contact_number');
            $table->text('photo_url')->nullable()->after('website');
            $table->decimal('latitude', 11, 8)->nullable()->after('region_id');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {    
            $table->dropColumn([
                'contact_number',
                'photo_url',
                'website',
                'latitude',
                'longitude'
            ]);
        });
    }
};
