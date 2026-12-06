<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cafe_table_id')->constrained()->restrictOnDelete();
            $table->date('booking_date');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedTinyInteger('guests');
            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();
            $table->string('client_token', 64)->nullable()->unique();
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancelled_reason', 255)->nullable();
            $table->timestamps();

            $table->index(['cafe_table_id', 'starts_at', 'ends_at']);
            $table->index(['booking_date', 'status']);
            $table->index(['user_id', 'booking_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
