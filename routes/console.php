<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tax:import-rates {path? : Path to a VehicleSystem rates.json (defaults to database/data/tax_rates.json)}', function (?string $path = null) {
    $path ??= database_path('data/tax_rates.json');
    (new \App\Services\Tax\RatesImporter())->importFile($path);
    $this->info("Tax rates imported from {$path}");
})->purpose('Load vehicle tax rates from a rates.json file into the database');
