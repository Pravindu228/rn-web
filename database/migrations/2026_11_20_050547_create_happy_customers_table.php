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
        Schema::create('happy_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('vehicle_name', 150)->nullable(); // e.g. "Toyota Land Cruiser Prado" or "Honda Vezel"
            $table->text('image_url');
            $table->string('public_id', 255)->nullable();
            $table->text('story')->nullable(); // optional note / review
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('happy_customers');
    }
};
