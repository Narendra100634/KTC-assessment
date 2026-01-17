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
        Schema::create('post_assesments', function (Blueprint $table) {
            $table->id();
            $table->integer('user_participant_id')->nullable();
            $table->integer('question_id')->nullable();
            $table->string('answer_id')->nullable(); 
            $table->integer('question_status')->nullable();
            $table->string('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
