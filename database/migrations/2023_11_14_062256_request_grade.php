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
        Schema::create('request_grade', function (Blueprint $table) {
            $table->id('req_id');
            $table->tinyInteger('status')->default(0)->comment('0=None, 1=Request');
            $table->tinyInteger('approve')->default(0)->comment('0=None, 1=Decline, 2=Approved');
            $table->tinyInteger('change')->default(0)->comment('0=Close, 1=Open');
            $table->string('reason');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_grade');
    }
};
