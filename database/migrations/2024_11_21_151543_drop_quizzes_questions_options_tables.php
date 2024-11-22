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
        // Drop foreign key constraints from the options table
        Schema::table('options', function (Blueprint $table) {
            // Check if the foreign key exists before dropping it
            if (Schema::hasColumn('options', 'question_id')) {
                $table->dropForeign(['question_id']); // Drop the foreign key constraint
            }
        });

        // Drop foreign key constraints from the questions table
        Schema::table('questions', function (Blueprint $table) {
            // Check if the foreign key exists before dropping it
            if (Schema::hasColumn('questions', 'quiz_id')) {
                $table->dropForeign(['quiz_id']); // Drop the foreign key constraint
            }
        });

        // Now drop the tables in the correct order
        Schema::dropIfExists('options'); // Drop options table first
        Schema::dropIfExists('questions'); // Drop questions table second
        Schema::dropIfExists('quizzes'); // Drop quizzes table last
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // If you want to recreate the tables in the down method, you can do so here.
        // Adjust the columns as per your original table structure.

        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lesson_id'); // FK for lessons
            $table->string('title');
            $table->timestamps();

            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id'); // FK for quizzes
            $table->text('question_text'); // Question content
            $table->string('question_type'); // E.g., multiple-choice, true/false
            $table->timestamps();

            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');
        });

        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id'); // FK for questions
            $table->string('option_text'); // Option content
            $table->boolean('is_correct')->default(false); // Indicates correct answer
            $table->timestamps();

            $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
        });
    }
};
