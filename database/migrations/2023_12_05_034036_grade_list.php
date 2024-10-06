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
        Schema::create('grade_list', function (Blueprint $table) {
            $table->id('grade_id');
            $table->foreignId('cl_id');
            $table->foreignId('req_id')->nullable();
            $table->string('midterm')->nullable();
            $table->string('final')->nullable();
            $table->string('finalGrade')->nullable();
            $table->string('remarks')->nullable();    
            $table->tinyInteger('status')->default(0)->comment('0=None, 1=Submitted');
            $table->tinyInteger('verify')->default(0)->comment('0=None, 1=Verified');
            $table->tinyInteger('deploy')->default(0)->comment('0=None, 1=Deployed');
            $table->timestamps();

            $table->foreign('cl_id')->references('cl_id')->on('class_list')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('req_id')->references('req_id')->on('request_grade')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_list');
    }
};
