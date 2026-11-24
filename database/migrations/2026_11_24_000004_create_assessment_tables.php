<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_instruments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_instrument_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->text('prompt');
            $table->unique(['assessment_instrument_id', 'position']);
        });

        Schema::create('recommendation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_instrument_id')->constrained()->cascadeOnDelete();
            $table->string('band');
            $table->string('title');
            $table->text('body');
            $table->timestamps();
            $table->unique(['assessment_instrument_id', 'band']);
        });

        Schema::create('assessment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_instrument_id')->constrained();
            $table->foreignId('puskesmas_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_name')->nullable();
            $table->string('patient_code')->nullable();
            $table->unsignedTinyInteger('yes_count');
            $table->string('band');
            $table->text('explanation');
            $table->text('recommendation')->nullable();
            $table->timestamps();
            $table->index(['puskesmas_id', 'created_at']);
        });

        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessment_question_id')->constrained();
            $table->string('answer', 3);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
        Schema::dropIfExists('assessment_submissions');
        Schema::dropIfExists('recommendation_rules');
        Schema::dropIfExists('assessment_questions');
        Schema::dropIfExists('assessment_instruments');
    }
};
