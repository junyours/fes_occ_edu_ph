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
        Schema::create('sentiment', function (Blueprint $table) {
            $table->id('sentiment_id');
            $table->foreignId('comment_id')->nullable();
            $table->string('word')->unique();
            $table->tinyInteger('sentiment')->default(0)->comment('0=Neutral, 1=Postive, 2=Negative');
            $table->timestamps();

            $table->foreign('comment_id')->references('comment_id')->on('comments')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sentiment');
    }
};
