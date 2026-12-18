<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->json('choices');
            $table->unsignedTinyInteger('correct_answer_index');
            $table->text('explanation')->nullable();
            $table->unsignedInteger('points')->default(500);
            $table->unsignedInteger('timer_seconds')->default(30);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('quiz_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('code', 8)->unique();
            $table->enum('status', ['waiting', 'live', 'paused', 'ended'])->default('waiting');
            $table->unsignedInteger('current_question')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('room_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_room_id')->constrained()->cascadeOnDelete();
            $table->string('nickname');
            $table->string('avatar')->default('owl');
            $table->string('session_key');
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedBigInteger('total_response_time_ms')->default(0);
            $table->timestamps();
        });

        Schema::create('participant_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_participant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('selected_answer_index');
            $table->boolean('is_correct');
            $table->unsignedInteger('points')->default(0);
            $table->unsignedInteger('response_time_ms')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_answers');
        Schema::dropIfExists('room_participants');
        Schema::dropIfExists('quiz_rooms');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('quizzes');
    }
};
