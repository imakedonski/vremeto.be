<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'municipality_id',
        'slug',
        'altitude',
        'longitude',
        'altitude',
    ];
}
