<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('evaluatee_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('coding_contribution');
            $table->unsignedTinyInteger('sprint_reliability');
            $table->unsignedTinyInteger('documentation_contribution');
            $table->timestamps();
            $table->unique(['team_id', 'evaluator_id', 'evaluatee_id']);
            $table->index(['team_id', 'evaluatee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_evaluations');
    }
};
