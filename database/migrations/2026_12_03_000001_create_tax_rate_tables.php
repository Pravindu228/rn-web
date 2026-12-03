<?php

use App\Services\Tax\RatesImporter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle import tax rates for the public Tax Calculator.
 * Initial values come from database/data/tax_rates.json, a copy of the tax
 * sections of the VehicleSystem rates.json. Admins edit them in Admin > Tax Rates.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('tax_fuel_classes', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();          // petrol, hybrid, ev, ...
            $table->string('label', 100);
            $table->text('description')->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('basis', 5)->default('cc');    // cc | kw
            $table->boolean('requires_age')->default(false);
            $table->string('xid_status', 40)->default('MISSING');
            $table->text('xid_source')->nullable();
            $table->decimal('lxt_threshold', 15, 2)->nullable();
            $table->decimal('lxt_rate', 8, 4)->nullable(); // percent
            $table->string('lxt_status', 40)->default('MISSING');
            $table->boolean('is_public')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tax_xid_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fuel_class_id')->constrained('tax_fuel_classes')->cascadeOnDelete();
            $table->string('kind', 10)->default('per_unit');         // per_unit | flat
            $table->unsignedInteger('min_capacity')->nullable();     // flat bands only (inclusive)
            $table->unsignedInteger('max_capacity')->nullable();     // inclusive upper limit, null = no limit
            $table->string('hs_code', 50)->nullable();
            $table->decimal('rate', 15, 2)->nullable();              // per cc/kW (<=1 yr for age-rated), or flat amount
            $table->decimal('rate_1_3yr', 15, 2)->nullable();        // age-rated classes only
            $table->decimal('rate_over_3yr', 15, 2)->nullable();     // age-rated classes only
            $table->timestamps();
        });

        (new RatesImporter())->importFile(database_path('data/tax_rates.json'));
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_xid_bands');
        Schema::dropIfExists('tax_fuel_classes');
        Schema::dropIfExists('tax_settings');
    }
};
