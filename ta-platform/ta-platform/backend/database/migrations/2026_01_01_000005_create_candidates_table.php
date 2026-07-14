<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vacancy_id')->constrained('vacancies');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('source')->nullable(); // referral, job portal, linkedin, etc
            $table->enum('current_stage', [
                'applied', 'screening', 'hr_interview', 'user_interview',
                'technical_test', 'offering', 'medical_checkup', 'hiring',
                'join', 'rejected',
            ])->default('applied');
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('candidate_pipeline_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->string('from_stage')->nullable();
            $table->string('to_stage');
            $table->foreignUuid('moved_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamp('moved_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_pipeline_history');
        Schema::dropIfExists('candidates');
    }
};
