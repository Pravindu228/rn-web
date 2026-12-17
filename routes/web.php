<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HappyCustomerController as AdminHappyCustomerController;
use App\Http\Controllers\Admin\ImportVehicleController as AdminImportVehicleController;
use App\Http\Controllers\Admin\TaxRateController as AdminTaxRateController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\HappyCustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImportVehiclePublicController;
use App\Http\Controllers\LeasingCalculatorController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TaxCalculatorController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (NO Admin Links Anywhere Here)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [VehicleController::class, 'index'])->name('cars.index');
Route::get('/browse-cars', [VehicleController::class, 'index'])->name('cars.browse');
Route::get('/cars/{id}', [VehicleController::class, 'show'])->name('cars.show');
Route::get('/import-cars', [ImportVehiclePublicController::class, 'index'])->name('import-cars.index');
Route::get('/import-cars/{id}', [ImportVehiclePublicController::class, 'show'])->name('import-cars.show');
Route::get('/happy-customers', [HappyCustomerController::class, 'index'])->name('happy-customers.index');
Route::get('/calculator', fn () => view('calculator'))->name('calculator');
Route::get('/tax-calculator', [TaxCalculatorController::class, 'index'])->name('tax-calculator');
Route::get('/tax-calculator/result', [TaxCalculatorController::class, 'result'])->name('tax-calculator.result');
Route::get('/leasing-calculator', [LeasingCalculatorController::class, 'index'])->name('leasing-calculator');
Route::get('/leasing-calculator/result', [LeasingCalculatorController::class, 'result'])->name('leasing-calculator.result');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/about', fn () => view('about'))->name('about');
Route::get('/sell-car', fn () => view('sell-car'))->name('sell-car');
Route::get('/contact', fn () => view('contact'))->name('contact');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (Obscured URL: /rnpvtadminen)
|--------------------------------------------------------------------------
| NOTE: The obscure URL is NOT the security mechanism. Session authentication
| and AdminMiddleware strictly protect all administrative privileges.
*/
Route::prefix('rnpvtadminen')->name('admin.')->group(function () {
    // Entry point / Login
    Route::get('/', [AdminAuthController::class, 'entry'])->name('entry');
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Authenticated & Authorized Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Vehicle Management
        Route::get('/cars', [AdminVehicleController::class, 'index'])->name('cars.index');
        Route::get('/cars/create', [AdminVehicleController::class, 'create'])->name('cars.create');
        Route::post('/cars', [AdminVehicleController::class, 'store'])->name('cars.store');
        Route::get('/cars/{id}/edit', [AdminVehicleController::class, 'edit'])->name('cars.edit');
        Route::put('/cars/{id}', [AdminVehicleController::class, 'update'])->name('cars.update');
        Route::patch('/cars/{id}', [AdminVehicleController::class, 'update']);
        Route::delete('/cars/{id}', [AdminVehicleController::class, 'destroy'])->name('cars.destroy');
        Route::patch('/cars/{id}/status', [AdminVehicleController::class, 'updateStatus'])->name('cars.status');

        // Individual Image Management
        Route::delete('/cars/{vehicle}/images/{image}', [AdminVehicleController::class, 'destroyImage'])->name('cars.images.destroy');
        Route::post('/cars/{vehicle}/images/{image}/primary', [AdminVehicleController::class, 'setPrimaryImage'])->name('cars.images.primary');

        // Happy Customers Management
        Route::get('/happy-customers', [AdminHappyCustomerController::class, 'index'])->name('happy-customers.index');
        Route::get('/happy-customers/create', [AdminHappyCustomerController::class, 'create'])->name('happy-customers.create');
        Route::post('/happy-customers', [AdminHappyCustomerController::class, 'store'])->name('happy-customers.store');
        Route::get('/happy-customers/{id}/edit', [AdminHappyCustomerController::class, 'edit'])->name('happy-customers.edit');
        Route::put('/happy-customers/{id}', [AdminHappyCustomerController::class, 'update'])->name('happy-customers.update');
        Route::delete('/happy-customers/{id}', [AdminHappyCustomerController::class, 'destroy'])->name('happy-customers.destroy');
        Route::patch('/happy-customers/{id}/toggle', [AdminHappyCustomerController::class, 'toggleStatus'])->name('happy-customers.toggle');

        // Personal Import Vehicles Management
        Route::get('/import-cars', [AdminImportVehicleController::class, 'index'])->name('import-cars.index');
        Route::get('/import-cars/create', [AdminImportVehicleController::class, 'create'])->name('import-cars.create');
        Route::post('/import-cars', [AdminImportVehicleController::class, 'store'])->name('import-cars.store');
        Route::get('/import-cars/{id}/edit', [AdminImportVehicleController::class, 'edit'])->name('import-cars.edit');
        Route::put('/import-cars/{id}', [AdminImportVehicleController::class, 'update'])->name('import-cars.update');
        Route::delete('/import-cars/{id}', [AdminImportVehicleController::class, 'destroy'])->name('import-cars.destroy');
        Route::patch('/import-cars/{id}/status', [AdminImportVehicleController::class, 'updateStatus'])->name('import-cars.status');
        Route::delete('/import-cars/{vehicle}/images/{image}', [AdminImportVehicleController::class, 'destroyImage'])->name('import-cars.images.destroy');

        // Vehicle Import Tax Rates (used by the public Tax Calculator)
        Route::get('/tax-rates', [AdminTaxRateController::class, 'index'])->name('tax-rates.index');
        Route::put('/tax-rates/settings', [AdminTaxRateController::class, 'updateSettings'])->name('tax-rates.settings');
        Route::get('/tax-rates/export', [AdminTaxRateController::class, 'export'])->name('tax-rates.export');
        Route::post('/tax-rates/import', [AdminTaxRateController::class, 'import'])->name('tax-rates.import');
        Route::get('/tax-rates/classes/{fuelClass}', [AdminTaxRateController::class, 'editClass'])->name('tax-rates.classes.edit');
        Route::put('/tax-rates/classes/{fuelClass}', [AdminTaxRateController::class, 'updateClass'])->name('tax-rates.classes.update');
        Route::post('/tax-rates/classes/{fuelClass}/bands', [AdminTaxRateController::class, 'storeBand'])->name('tax-rates.bands.store');
        Route::put('/tax-rates/bands/{band}', [AdminTaxRateController::class, 'updateBand'])->name('tax-rates.bands.update');
        Route::delete('/tax-rates/bands/{band}', [AdminTaxRateController::class, 'destroyBand'])->name('tax-rates.bands.destroy');
    });
});
