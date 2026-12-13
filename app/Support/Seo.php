<?php

namespace App\Support;

use App\Models\ImportVehicle;
use App\Models\Vehicle;
use Illuminate\Support\Str;

/**
 * Builds schema.org structured data (JSON-LD) and SEO text for public pages.
 */
class Seo
{
    public static function jsonLd(array $data): string
    {
        return '<script type="application/ld+json">'
            . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
            . '</script>';
    }

    /** @param array<string, string|null> $items label => url (null for the current page) */
    public static function breadcrumbs(array $items): array
    {
        $list = [];
        $pos = 1;
        foreach ($items as $label => $url) {
            $list[] = array_filter([
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $label,
                'item' => $url ?? url()->current(),
            ]);
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    public static function vehicleDescription(Vehicle|ImportVehicle $v, string $suffix): string
    {
        $parts = array_filter([
            $v->year ? (string) $v->year : null,
            $v->condition,
            $v->fuel_type,
            $v->transmission,
            $v->mileage ? number_format($v->mileage) . ' km' : null,
            $v instanceof Vehicle ? $v->engine_capacity : null,
            $v instanceof Vehicle && $v->location ? 'in ' . $v->location : null,
        ]);

        return Str::limit($v->title . ' – ' . implode(', ', $parts) . '. ' . $suffix, 158, '…');
    }

    public static function carSchema(Vehicle|ImportVehicle $v, string $url, string $availability): array
    {
        $images = $v->relationLoaded('images') && $v->images->isNotEmpty()
            ? $v->images->pluck('image_url')->take(10)->values()->all()
            : [$v->featured_image_url];

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Car',
            'name' => $v->title,
            'url' => $url,
            'image' => $images,
            'brand' => ['@type' => 'Brand', 'name' => $v->brand],
            'model' => $v->model,
            'vehicleModelDate' => $v->year ? (string) $v->year : null,
            'fuelType' => $v->fuel_type,
            'vehicleTransmission' => $v->transmission,
            'itemCondition' => strcasecmp((string) $v->condition, 'Brand New') === 0 || strcasecmp((string) $v->condition, 'New') === 0
                ? 'https://schema.org/NewCondition'
                : 'https://schema.org/UsedCondition',
            'description' => $v->description ? Str::limit(trim(strip_tags($v->description)), 500) : null,
        ];

        if ($v->mileage) {
            $data['mileageFromOdometer'] = ['@type' => 'QuantitativeValue', 'value' => (int) $v->mileage, 'unitCode' => 'KMT'];
        }
        if ($v instanceof Vehicle) {
            $data['bodyType'] = $v->body_type;
            if ($cc = (int) preg_replace('/\D/', '', (string) $v->engine_capacity)) {
                $data['vehicleEngine'] = [
                    '@type' => 'EngineSpecification',
                    'engineDisplacement' => ['@type' => 'QuantitativeValue', 'value' => $cc, 'unitCode' => 'CMQ'],
                ];
            }
        }

        if ($v->price) {
            $upwards = $v instanceof ImportVehicle && $v->is_upwards_price;
            $data['offers'] = array_filter([
                '@type' => $upwards ? 'AggregateOffer' : 'Offer',
                'priceCurrency' => 'LKR',
                'price' => $upwards ? null : (float) $v->price,
                'lowPrice' => $upwards ? (float) $v->price : null,
                'offerCount' => $upwards ? 1 : null,
                'availability' => $availability,
                'url' => $url,
                'seller' => ['@id' => url('/') . '#business'],
                'areaServed' => 'LK',
            ], fn ($x) => $x !== null);
        }

        return array_filter($data, fn ($x) => $x !== null && $x !== '');
    }
}
