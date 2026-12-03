<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxFuelClass extends Model
{
    public const STATUSES = ['CONFIRMED', 'GAZETTE_VERIFIED', 'UNVERIFIED', 'UNVERIFIED_KEI_BAND', 'MISSING'];

    protected $fillable = [
        'key', 'label', 'description', 'icon', 'basis', 'requires_age',
        'xid_status', 'xid_source', 'lxt_threshold', 'lxt_rate', 'lxt_status',
        'is_public', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'requires_age'  => 'boolean',
            'is_public'     => 'boolean',
            'lxt_threshold' => 'float',
            'lxt_rate'      => 'float',
            'sort_order'    => 'integer',
        ];
    }

    public function bands(): HasMany
    {
        return $this->hasMany(TaxXidBand::class, 'fuel_class_id');
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true)->orderBy('sort_order');
    }

    public function getUnitAttribute(): string
    {
        return $this->basis === 'kw' ? 'kW' : 'cc';
    }

    /** True when rates are known well enough to show a figure. */
    public function isQuotable(): bool
    {
        return $this->xid_status !== 'MISSING' && $this->lxt_status !== 'MISSING';
    }
}
