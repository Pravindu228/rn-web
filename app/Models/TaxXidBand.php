<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxXidBand extends Model
{
    protected $fillable = [
        'fuel_class_id', 'kind', 'min_capacity', 'max_capacity', 'hs_code',
        'rate', 'rate_1_3yr', 'rate_over_3yr',
    ];

    protected function casts(): array
    {
        return [
            'min_capacity'  => 'integer',
            'max_capacity'  => 'integer',
            'rate'          => 'float',
            'rate_1_3yr'    => 'float',
            'rate_over_3yr' => 'float',
        ];
    }

    public function fuelClass(): BelongsTo
    {
        return $this->belongsTo(TaxFuelClass::class, 'fuel_class_id');
    }
}
