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
        Schema::create('criteria', function (Blueprint $table) {
            $table->id('criteria_id');
            $table->string('criteria');
            $table->string('recommendation')->nullable();
            $table->string('suggestion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $data=array('Classroom Management', 'Teaching Competence', 'Personality', 'Knowledge in Technology');

        foreach($data as $value) {
            DB::table('criteria')->insert(array('criteria' => $value));
        };
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
