<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'title',
        'brand',
        'model',
        'year',
        'price',
        'fuel',
        'transmission',
        'location',
        'description',
        'image',
    ];
}