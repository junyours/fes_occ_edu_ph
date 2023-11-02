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
        Schema::create('eval_question', function (Blueprint $table) {
            $table->id('eq_id');
            $table->foreignId('question_id');
            $table->string('question');
            $table->foreignId('criteria_id');
            $table->string('criteria');
            $table->foreignId('evaluation_id');
            $table->string('school_year');
            $table->string('semester');
            $table->tinyInteger('status')->default(0)->comment('0=Not Publish, 1=Publish');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eval_question');
    }
};
