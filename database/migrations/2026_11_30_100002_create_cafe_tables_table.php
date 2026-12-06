<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafe_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->unsignedTinyInteger('capacity');
            $table->string('shape', 10)->default('round');
            $table->decimal('x_percent', 5, 2)->default(50);
            $table->decimal('y_percent', 5, 2)->default(50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['floor_id', 'code']);
            $table->index(['floor_id', 'is_active']);
            $table->index('capacity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafe_tables');
    }
};
