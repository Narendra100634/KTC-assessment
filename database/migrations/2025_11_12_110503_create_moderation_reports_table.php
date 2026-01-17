<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('moderation_reports', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id')->nullable();
            $table->integer('participant_id')->nullable();            
            $table->integer('learner_id_number')->nullable();
            $table->integer('declaration_authenticity')->nullable();
            $table->integer('medical_self_declaration')->nullable();
            $table->integer('assessment_contract')->nullable();
            $table->integer('test_marked_correctly')->nullable();
            $table->integer('total_marks_counted_correctly')->nullable();
            $table->integer('practical_assessment_test_marked_correctly)')->nullable();
            $table->integer('feedback_assessment_completed_by_learner)')->nullable();
            $table->integer('learner_assessor_signed')->nullable();
            $table->integer('pass_fail_statu_of_learner_before')->nullable();
            $table->integer('pass_fail_statu_of_learner_after')->nullable();
            $table->text('moderatior_id')->nullable();
            $table->text('moderatior_omment')->nullable();
            $table->text('assessor_id')->nullable();
            $table->text('assessor_omment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moderation_reports');
    }
};
