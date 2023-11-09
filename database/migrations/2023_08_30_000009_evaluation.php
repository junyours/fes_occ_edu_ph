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
        Schema::create('evaluation', function (Blueprint $table) {
            $table->id('evaluation_id');
            $table->string('school_year');
            $table->enum('semester', ['First', 'Second', 'Summer']);
            $table->tinyInteger('status')->default(0)->comment('0=Inactive, 1=Active');
            $table->string('filename')->nullable();
            $table->tinyInteger('statuspub')->default(0)->comment('0=Need to be publish, 1=Published');
            $table->timestamps();
            $table->softDeletes();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation');
    }
};
