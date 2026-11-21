<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportVehicleImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_vehicle_id',
        'image_url',
        'public_id',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function importVehicle(): BelongsTo
    {
        return $this->belongsTo(ImportVehicle::class, 'import_vehicle_id');
    }
}
