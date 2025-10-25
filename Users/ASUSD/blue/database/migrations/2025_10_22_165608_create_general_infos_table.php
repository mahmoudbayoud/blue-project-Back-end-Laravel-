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
        Schema::create('general_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kyc_record_id')->constrained('kyc_records')->cascadeOnDelete();
            $table->string('first_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('first_name_arabic')->nullable();
            $table->string('father_name_arabic')->nullable();
            $table->string('last_name_arabic')->nullable();
            $table->string('mothers_maiden_name')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('Number_of_civil_register')->nullable();
            $table->enum('gender',['Male','Female']);
            $table->enum('marital_status',['Single','Married','Divorced','Widowed']);
            $table->date('date_of_birth')->nullable();
            $table->string('email')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('spouse_profession')->nullable();
            $table->string('place_of_civil_register')->nullable();
            $table->string('place_of_residence')->nullable();
            $table->string('governorate')->nullable();
            $table->string('district')->nullable();
            $table->string('street_name')->nullable();
            $table->string('building_name')->nullable();
            $table->string('floor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_infos');
    }
};
