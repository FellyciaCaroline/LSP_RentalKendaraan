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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->enum('vehicle_type', ['motorcycle', 'car']);
            $table->string('vehicle_name');
            $table->string('color');
            $table->enum('transmission', ['manual', 'automatic']);
            $table->string('fuel');
            $table->integer('seats');
            $table->decimal('price', 15, 2);
            $table->enum('status', ['available', 'rented'])->default('available');
            $table->string('vehicle_photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
