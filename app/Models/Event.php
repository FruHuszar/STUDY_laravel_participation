<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'early_bird_price',
        'price_multiplier',
        'early_bird_until',
    ];

    protected function casts(): array
    {
        return [
            'early_bird_price' => 'float',
            'price_multiplier' => 'float',
            'early_bird_until' => 'datetime',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}