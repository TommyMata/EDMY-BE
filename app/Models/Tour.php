<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'destination',
        'price',
        'duration_days',
        'max_capacity',
        'start_date',
        'end_date',
        'itinerary',
        'included_services',
        'image_url',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_days' => 'integer',
        'max_capacity' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'itinerary' => 'json',
        'included_services' => 'json',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
