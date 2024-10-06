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
        Schema::create('Mis', function (Blueprint $table) {
            $table->id('mis_id');
            $table->string('mis_firstname')->nullable();
            $table->string('mis_middlename')->nullable();
            $table->string('mis_lastname')->nullable();
            $table->foreignId('user_id');
            $table->timestamps();

            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });

        DB::table('Mis')->insert([
            'mis_firstname' => null, // or any value you want to insert
            'mis_middlename' => null, // or any value you want to insert
            'mis_lastname' => null, // or any value you want to insert
            'user_id' => 2, // Assuming the user_id is 1, you need to replace it with the actual user_id
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Mis');
    }
};
