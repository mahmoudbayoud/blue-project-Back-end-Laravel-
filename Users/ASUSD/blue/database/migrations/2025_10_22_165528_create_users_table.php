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
            $table->enum('user_type',['personal','entity'])->default('personal');
            $table->string('phone_number')->unique();
            $table->boolean('is_phone_verified')->default(false);
            $table->string('pin_code')->nullable(); // hashed or plain during dev
            $table->foreignId('nationality_id')->nullable()->constrained('nationalities')->nullOnDelete();
            $table->boolean('accepted_terms')->default(false);
            $table->boolean('can_transfer_money')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
