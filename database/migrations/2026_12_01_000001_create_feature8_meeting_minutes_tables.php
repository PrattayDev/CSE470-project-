<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('meeting_minutes')) {
            Schema::create('meeting_minutes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('consultation_slot_id')
                    ->unique()
                    ->constrained('consultation_slots')
                    ->cascadeOnDelete();

                $table->foreignId('recorded_by_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->text('summary')->nullable();
                $table->text('minutes')->nullable();
                $table->text('discussion_summary')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('action_items')) {
            Schema::create('action_items', function (Blueprint $table) {
                $table->id();

                $table->foreignId('consultation_slot_id')
                    ->constrained('consultation_slots')
                    ->cascadeOnDelete();

                $table->foreignId('meeting_minute_id')
                    ->nullable()
                    ->constrained('meeting_minutes')
                    ->cascadeOnDelete();

                $table->foreignId('assigned_to_team_id')
                    ->nullable()
                    ->constrained('teams')
                    ->nullOnDelete();

                $table->foreignId('created_by_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->string('title', 255)->nullable();
                $table->text('action_item')->nullable();
                $table->text('description')->nullable();
                $table->date('due_date')->nullable();

                $table->enum('status', [
                    'pending',
                    'in_progress',
                    'resolved'
                ])->default('pending');

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('action_items');
        Schema::dropIfExists('meeting_minutes');
    }
};