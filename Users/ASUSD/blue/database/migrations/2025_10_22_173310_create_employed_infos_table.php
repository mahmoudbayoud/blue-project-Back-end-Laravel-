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
        Schema::create('employed_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employment_info_id')->constrained('employment_infos')->cascadeOnDelete();
            $table->enum('sector',['private sector','public sector']);
            $table->string('profession')->nullable();
            $table->string('employer_company_name')->nullable();
            $table->date('date_of_employment')->nullable();
            $table->string('employer_company_address')->nullable();
            $table->string('street')->nullable();
            $table->string('governate')->nullable();
            $table->string('building')->nullable();
            $table->string('annual_income')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employed_infos');
    }
};
