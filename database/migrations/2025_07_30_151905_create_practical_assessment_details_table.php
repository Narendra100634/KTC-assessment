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
        Schema::create('practical_assessment_details', function (Blueprint $table) {
            $table->id();
            $table->integer('participant_id')->nullable();            
            $table->integer('activity_id')->nullable();
            $table->integer('task_id')->nullable();
            $table->integer('trainer_id')->nullable();
            $table->integer('re_status1')->nullable();
            $table->integer('re_status2')->nullable();
            $table->integer('re_status3')->nullable();
            $table->integer('avidance1')->nullable();
            $table->integer('avidance2')->nullable();
            $table->integer('avidance3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practical_assessment_details');
    }
};
