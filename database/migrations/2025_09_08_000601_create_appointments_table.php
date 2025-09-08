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
        Schema::create('doa', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('customer_id');
            $table->dateTime('date_time');
            $table->enum('status', ['scheduled', 'done', 'cancelled'])->default('scheduled');
            $table->timestamps();
            
            $table->foreign('customer_id')->references('id')->on('doaprueba');
            
            // Constraint único para evitar doble booking
            $table->unique(['customer_id', 'date_time'], 'UQ_Appointments_Slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doa');
    }
};
