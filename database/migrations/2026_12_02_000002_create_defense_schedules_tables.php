<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('defense_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->date('defense_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room', 120);
            $table->string('external_examiner_name', 120);
            $table->string('external_examiner_email', 150);
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['defense_date', 'start_time', 'end_time']);
        });

        Schema::create('defense_schedule_panel_members', function (Blueprint $table) {
            $table->foreignId('defense_schedule_id')
                ->constrained('defense_schedules')
                ->cascadeOnDelete();
            $table->foreignId('faculty_user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['defense_schedule_id', 'faculty_user_id']);
            $table->index('faculty_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('defense_schedule_panel_members');
        Schema::dropIfExists('defense_schedules');
    }
};
