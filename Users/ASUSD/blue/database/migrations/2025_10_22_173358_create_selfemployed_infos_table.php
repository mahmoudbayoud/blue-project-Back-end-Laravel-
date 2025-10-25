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
        Schema::create('self_employed_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employment_info_id')->constrained('employment_infos')->cascadeOnDelete();
            $table->string('nature_of_business')->nullable();
            $table->string('profession')->nullable();
            $table->string('business_name')->nullable();
            $table->string('number_of_years_in_business')->nullable();
            $table->string('business_Address')->nullable();
            $table->string('governate')->nullable();
            $table->string('street')->nullable();
            $table->string('building')->nullable();
            $table->string('annual_income')->nullable();
            $table->enum('other_source_of_income',['rental','inheritance','family support']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('selfemployed_infos');
    }
};
