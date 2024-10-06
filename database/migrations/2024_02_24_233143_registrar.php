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
        Schema::create('Registrar', function (Blueprint $table) {
            $table->id('reg_id');
            $table->string('reg_firstname')->nullable();
            $table->string('reg_middlename')->nullable();
            $table->string('reg_lastname')->nullable();
            $table->foreignId('user_id');
            $table->timestamps();

            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });

        DB::table('Registrar')->insert([
            'reg_firstname' => null, // or any value you want to insert
            'reg_middlename' => null, // or any value you want to insert
            'reg_lastname' => null,
            'user_id' => 3, // Assuming the user_id is 1, you need to replace it with the actual user_id
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Registrar');
    }
};
