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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('id_number')->unique();
            $table->string('password');
            $table->enum('user_type', ['MIS', 'Guidance', 'Registrar', 'Student', 'Faculty', 'Program Head'])->default('Student');
            $table->tinyInteger('pass_stats')->default(0)->comment('0=No, 1=Yes');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('users')->insert([
            'id_number' => 'guidance',
            'password' => Hash::make('guidance'),
            'user_type' => 'Guidance',
        ]);

        DB::table('users')->insert([
            'id_number' => 'mis',
            'password' => Hash::make('mis'),
            'user_type' => 'MIS',
        ]);

        DB::table('users')->insert([
            'id_number' => 'registrar',
            'password' => Hash::make('registrar'),
            'user_type' => 'Registrar',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
