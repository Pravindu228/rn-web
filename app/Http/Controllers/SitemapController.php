<?php

namespace App\Http\Controllers;

use App\Models\ImportVehicle;
use App\Models\Vehicle;
use Illuminate\Routing\Controller;

class SitemapController extends Controller
{
    /** XML sitemap of every public page and every active vehicle. */
    public function sitemap()
    {
        $static = [
            ['loc' => url('/'),                        'freq' => 'daily',   'priority' => '1.0'],
            ['loc' => route('cars.index'),             'freq' => 'daily',   'priority' => '0.9'],
            ['loc' => route('import-cars.index'),      'freq' => 'daily',   'priority' => '0.9'],
            ['loc' => route('tax-calculator'),         'freq' => 'weekly',  'priority' => '0.9'],
            ['loc' => route('happy-customers.index'),  'freq' => 'weekly',  'priority' => '0.6'],
            ['loc' => route('sell-car'),               'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('about'),                  'freq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('contact'),                'freq' => 'monthly', 'priority' => '0.6'],
        ];

        $vehicles = Vehicle::where('status', 'Active')->latest('updated_at')->get(['id', 'updated_at'])
            ->map(fn ($v) => ['loc' => route('cars.show', $v->id), 'lastmod' => $v->updated_at, 'freq' => 'weekly', 'priority' => '0.8']);

        $imports = ImportVehicle::where('status', 'Active')->latest('updated_at')->get(['id', 'updated_at'])
            ->map(fn ($v) => ['loc' => route('import-cars.show', $v->id), 'lastmod' => $v->updated_at, 'freq' => 'weekly', 'priority' => '0.7']);

        $urls = collect($static)->concat($vehicles)->concat($imports);

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** robots.txt pointing crawlers at the sitemap on whatever domain serves the site. */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /tax-calculator/result',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
