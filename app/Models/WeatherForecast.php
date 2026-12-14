<?php

namespace App\Models;

use App\WeatherCode;
use Illuminate\Database\Eloquent\Model;

class WeatherForecast extends Model
{
    protected function casts(): array
    {
        return [
            'weather_code' => WeatherCode::class,
        ];
    }
}
