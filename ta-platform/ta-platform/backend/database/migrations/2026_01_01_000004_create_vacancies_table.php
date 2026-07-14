<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('position');
            $table->foreignUuid('department_id')->constrained('departments');
            $table->foreignUuid('hiring_manager_id')->constrained('users');
            $table->foreignUuid('created_by')->constrained('users');
            $table->date('target_join_date');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('employment_type', ['permanent', 'contract', 'internship'])->default('permanent');
            $table->text('reason_hiring')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->enum('status', [
                'draft', 'pending_hr_approval', 'pending_director_approval',
                'active', 'in_process', 'closed', 'rejected', 'cancelled',
            ])->default('draft');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vacancy_approvals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vacancy_id')->constrained('vacancies')->cascadeOnDelete();
            $table->foreignUuid('approver_id')->constrained('users');
            $table->string('role'); // hr_manager, director
            $table->enum('decision', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancy_approvals');
        Schema::dropIfExists('vacancies');
    }
};
