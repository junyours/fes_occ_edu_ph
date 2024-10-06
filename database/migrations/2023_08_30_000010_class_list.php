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
        Schema::create('class_list', function (Blueprint $table) {
            $table->id('cl_id');
            $table->foreignId('evaluation_id');
            $table->string('curriculum')->nullable();
            $table->string('program');
            $table->string('major')->nullable();
            $table->string('year_level');
            $table->string('section');
            $table->string('class_code');
            $table->string('subject_code');
            $table->string('subject');
            $table->string('faculty_id');
            $table->string('faculty');
            $table->string('faculty_email');
            $table->string('id_no');
            $table->string('stud_lastname');
            $table->string('stud_firstname');
            $table->string('stud_middlename')->nullable();
            $table->string('gender')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email_add')->nullable();
            $table->timestamps();

            $table->foreign('evaluation_id')->references('evaluation_id')->on('evaluation')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_list');
    }
};
