<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCardsTable extends Migration
{
    public function up()
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lesson_id'); // FK for lessons
            $table->string('title')->nullable(); // Card title
            $table->text('content'); // Card content
            $table->string('image_url')->nullable(); // Optional image
            $table->integer('order')->default(0); // Order of cards in the lesson
            $table->timestamps();

            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cards');
    }
}
