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
            $table->string('title');
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->string('trim', 150)->nullable();
            $table->unsignedSmallInteger('year');
            $table->decimal('price', 15, 2);
            $table->string('condition', 50)->default('Used');
            $table->string('body_type', 50)->default('Sedan');
            $table->string('engine_capacity', 50)->nullable();
            $table->string('transmission', 50)->default('Automatic');
            $table->string('fuel_type', 50)->default('Petrol');
            $table->unsignedInteger('mileage')->default(0);
            $table->string('location', 100)->default('Colombo');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('Active'); // Active, Sold, Hidden
            $table->timestamps();

            $table->index('status');
            $table->index('brand');
            $table->index('year');
            $table->index('price');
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
