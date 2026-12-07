<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** All settings as key => value. */
    public static function map(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }

    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value === null ? null : (string) $value]);
    }
}
