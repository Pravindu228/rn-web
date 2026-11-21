<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ImportVehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'brand',
        'model',
        'year',
        'condition',
        'auction_grade',
        'mileage',
        'price',
        'is_upwards_price',
        'price_display_text',
        'fuel_type',
        'transmission',
        'country_source',
        'description',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year'             => 'integer',
            'mileage'          => 'integer',
            'price'            => 'decimal:2',
            'is_upwards_price' => 'boolean',
            'sort_order'       => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ImportVehicleImage::class, 'import_vehicle_id')
            ->orderBy('is_primary', 'desc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ImportVehicleImage::class, 'import_vehicle_id')
            ->where('is_primary', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active')->orderBy('sort_order', 'asc')->latest();
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->relationLoaded('primaryImage') && $this->primaryImage) {
            return $this->primaryImage->image_url;
        }

        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
            return $primary->image_url;
        }

        $image = $this->images()->where('is_primary', true)->first()
            ?? $this->images()->first();

        return $image?->image_url ?? 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80';
    }

    public function getFormattedPriceAttribute(): string
    {
        if (!empty($this->price_display_text)) {
            return $this->price_display_text;
        }

        if ($this->price === null || $this->price <= 0) {
            return 'Price on Inquiry';
        }

        $base = 'Rs. ' . number_format($this->price, 0);

        if ($this->is_upwards_price) {
            return $base . ' Upwards';
        }

        return $base;
    }

    public function getFormattedMileageAttribute(): string
    {
        if ($this->mileage === null || $this->mileage <= 0) {
            return '0 KM / Brand New';
        }
        return number_format($this->mileage) . ' KM';
    }
}
