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
        Schema::create('participant_datas', function (Blueprint $table) {
            $table->id();           
            $table->integer('event_id')->nullable();
            $table->integer('participant_id')->nullable();
            $table->integer('participant_name')->nullable();
            $table->integer('trainer_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participant_datas');
    }
};
