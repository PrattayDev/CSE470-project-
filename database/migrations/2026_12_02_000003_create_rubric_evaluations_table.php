<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rubric_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('evaluated_by')->constrained('users')->cascadeOnDelete();
            $table->decimal('srs_and_sprint_marks', 4, 2)->default(0);
            $table->decimal('mvc_implementation_marks', 4, 2)->default(0);
            $table->decimal('individual_viva_marks', 4, 2)->default(0);
            $table->decimal('total_marks', 5, 2)->default(0);
            $table->text('viva_remarks')->nullable();
            $table->boolean('is_finalized')->default(false);
            $table->timestamps();
            $table->unique(['team_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rubric_evaluations');
    }
};
