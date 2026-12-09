<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasIndex('rubric_evaluations', ['team_id', 'student_id'], 'unique')) {
            Schema::table('rubric_evaluations', function (Blueprint $table) {
                $table->unique(['team_id', 'student_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('rubric_evaluations', ['team_id', 'student_id'], 'unique')) {
            Schema::table('rubric_evaluations', function (Blueprint $table) {
                $table->dropUnique(['team_id', 'student_id']);
            });
        }
    }
};
