<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('meeting_minutes', 'assigned_to')) {
            Schema::table('meeting_minutes', function (Blueprint $table) {
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('meeting_minutes', 'due_date')) {
            Schema::table('meeting_minutes', function (Blueprint $table) {
                $table->date('due_date')->nullable();
            });
        }

        if (!Schema::hasColumn('rubric_evaluations', 'is_finalized')) {
            Schema::table('rubric_evaluations', function (Blueprint $table) {
                $table->boolean('is_finalized')->default(false);
            });
        }

    }

    public function down(): void
    {
    }
};
