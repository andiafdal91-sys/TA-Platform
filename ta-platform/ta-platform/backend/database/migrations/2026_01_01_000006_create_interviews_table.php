<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->foreignUuid('vacancy_id')->constrained('vacancies');
            $table->foreignUuid('interviewer_id')->constrained('users');
            $table->enum('type', ['hr_interview', 'user_interview', 'technical_test']);
            $table->timestamp('scheduled_at');
            $table->integer('duration_minutes')->default(60);
            $table->string('calendar_event_id')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $table->timestamps();
        });

        Schema::create('interview_evaluations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('interview_id')->constrained('interviews')->cascadeOnDelete();
            $table->foreignUuid('interviewer_id')->constrained('users');
            $table->unsignedTinyInteger('score')->nullable(); // 1-10
            $table->enum('recommendation', ['strong_hire', 'hire', 'no_hire', 'strong_no_hire'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_evaluations');
        Schema::dropIfExists('interviews');
    }
};
