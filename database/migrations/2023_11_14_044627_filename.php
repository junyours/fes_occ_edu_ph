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
        Schema::create('filename', function (Blueprint $table) {
            $table->id('file_id');
            $table->foreignId('evaluation_id');
            $table->string('filename')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('evaluation_id')->references('evaluation_id')->on('evaluation')->onDelete('cascade')->onUpdate('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filename');
    }
};
