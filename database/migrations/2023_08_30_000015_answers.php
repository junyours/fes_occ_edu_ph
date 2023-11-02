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
        Schema::create('answers', function (Blueprint $table) {
            $table->id('answer_id');
            $table->foreignId('cl_id');
            $table->foreignId('question_id');
            $table->string('answer');
            $table->timestamps();

            //$table->foreign('cl_id')->references('cl_id')->on('class_list')->onDelete('cascade')->onUpdate('cascade');
            //$table->foreign('eq_id')->references('eq_id')->on('eval_question')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
