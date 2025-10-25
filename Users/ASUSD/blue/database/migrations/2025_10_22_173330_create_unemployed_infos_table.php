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
        Schema::create('unemployed_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employment_info_id')->constrained('employment_infos')->cascadeOnDelete();
            $table->enum('reason_of_unemployment',['unemployed','student','retired']);
            $table->string('previous_occupation')->nullable();
            $table->enum('source_of_income',['rental','inheritance','family support','retirement funds']);
            $table->string('estimated_annual_income')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unemployed_infos');
    }
};
