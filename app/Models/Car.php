<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'model',
        'year',
        'color',
        'price',
        'mileage',
        'fuel_type',
        'transmission',
        'engine_capacity',
        'condition',
        'registration_number',
        'chassis_number',
        'owner_name',
        'city',
        'description',
        'image_url',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];
}
