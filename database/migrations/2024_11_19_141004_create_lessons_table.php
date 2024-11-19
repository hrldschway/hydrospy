<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonsTable extends Migration
{
    public function up()
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id'); // FK for courses
            $table->string('title');
            $table->text('content')->nullable(); // Optional text content
            $table->string('video_url')->nullable(); // Video URL for the lesson
            $table->integer('duration')->nullable(); // Duration in minutes
            $table->integer('order')->default(0); // Order of lessons in the course
            $table->timestamps();

            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('lessons');
    }
}
