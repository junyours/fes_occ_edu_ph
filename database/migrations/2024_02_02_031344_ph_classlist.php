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
        Schema::create('ph_classlist', function (Blueprint $table) {
            $table->id('phcl_id');
            $table->foreignId('ph_evalid');
            $table->string('curriculum');
            $table->string('program');
            $table->string('major')->nullable();
            $table->string('year_level');
            $table->string('section');
            $table->string('faculty_id');
            $table->string('faculty');
            $table->string('subject_code');
            $table->string('subject');
            $table->string('id_no');
            $table->string('stud_lastname');
            $table->string('stud_firstname');
            $table->string('stud_middlename')->nullable();
            $table->string('gender')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email_add')->nullable();
            $table->timestamps();

            $table->foreign('ph_evalid')->references('ph_evalid')->on('ph_evaluation')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ph_classlist');
    }
};
