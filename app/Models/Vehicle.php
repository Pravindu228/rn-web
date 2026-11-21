<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'brand',
        'model',
        'trim',
        'year',
        'price',
        'condition',
        'body_type',
        'engine_capacity',
        'transmission',
        'fuel_type',
        'mileage',
        'location',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'year' => 'integer',
            'mileage' => 'integer',
        ];
    }

    /**
     * Relationship: A vehicle has many images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Relationship: The primary image for this vehicle.
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(VehicleImage::class)->where('is_primary', true);
    }

    /**
     * Scope for Active vehicles displayed on public pages.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Get primary image URL or fallback to first image or placeholder.
     */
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

    /**
     * Formatted Sri Lankan Rupee price (e.g. Rs. 8,950,000.00).
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rs. ' . number_format($this->price, 2);
    }

    /**
     * Formatted mileage.
     */
    public function getFormattedMileageAttribute(): string
    {
        return number_format($this->mileage) . ' KM';
    }
}
