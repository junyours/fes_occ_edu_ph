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
        Schema::create('department_head', function (Blueprint $table) {
            $table->id('dh_id');
            $table->string('dh_firstname')->nullable();
            $table->string('dh_middlename')->nullable();
            $table->string('dh_lastname')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('user_id');
            $table->string('department')->nullable();
            $table->tinyInteger('status')->default(1)->comment('0=Inactive, 1=Active');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_head');
    }
};
