<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_detail_id')
                  ->constrained('booking_details')
                  ->cascadeOnDelete();
            $table->string('ticket_code')->unique();
            $table->enum('status', [
                'active',
                'used',
                'cancelled'
            ])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_tickets');
    }
};