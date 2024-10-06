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
        Schema::create('curriculum_subject', function (Blueprint $table) {
            $table->id('cs_id');
            $table->foreignId('curriculum_id');
            $table->enum('semester', ['First', 'Second', 'Summer']);
            $table->enum('yearlevel', ['First', 'Second', 'Third', 'Fourth']);
            $table->foreignId('requisite_id');
            $table->timestamps();

            $table->foreign('curriculum_id')->references('curriculum_id')->on('curriculum')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('requisite_id')->references('requisite_id')->on('prerequisite')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_subject');
    }
};
