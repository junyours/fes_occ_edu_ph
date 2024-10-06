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
        Schema::create('guidance', function (Blueprint $table) {
            $table->id('gc_id');
            $table->string('gc_firstname')->nullable();
            $table->string('gc_middlename')->nullable();
            $table->string('gc_lastname')->nullable();
            $table->foreignId('user_id');
            $table->timestamps();

            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });

         // Insert a new guidance record into the database
         DB::table('guidance')->insert([
            'gc_firstname' => null, // or any value you want to insert
            'gc_middlename' => null, // or any value you want to insert
            'gc_lastname' => null, // or any value you want to insert
            'user_id' => 1, // Assuming the user_id is 1, you need to replace it with the actual user_id
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guidance');
    }
};
