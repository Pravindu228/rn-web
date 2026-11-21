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
        Schema::create('import_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year');
            $table->string('condition', 50)->default('Reconditioned'); // Brand New, Reconditioned
            $table->string('auction_grade', 50)->nullable(); // e.g. "4.5", "5.0", "6 / S", "Brand New"
            $table->unsignedInteger('mileage')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->boolean('is_upwards_price')->default(true); // "Upwards" suffix: e.g. "Rs. 18,500,000 Upwards"
            $table->string('price_display_text', 100)->nullable(); // Custom text override e.g. "Rs. 25M Upwards"
            $table->string('fuel_type', 50)->nullable()->default('Petrol');
            $table->string('transmission', 50)->nullable()->default('Automatic');
            $table->string('country_source', 100)->nullable()->default('Japan'); // Japan / Europe / UK
            $table->text('description')->nullable();
            $table->string('status', 20)->default('Active'); // Active, Closed, Hidden
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('status');
            $table->index('sort_order');
        });

        Schema::create('import_vehicle_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_vehicle_id')->constrained('import_vehicles')->cascadeOnDelete();
            $table->text('image_url');
            $table->string('public_id', 255)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['import_vehicle_id', 'is_primary']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_vehicle_images');
        Schema::dropIfExists('import_vehicles');
    }
};
