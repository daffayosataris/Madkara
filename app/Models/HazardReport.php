<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HazardReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_name',
        'location_name',
        'category',
        'description',
        'latitude',
        'longitude',
        'photo_path',
        'status',
        'risk_score',
        'zone_level',
    ];
}