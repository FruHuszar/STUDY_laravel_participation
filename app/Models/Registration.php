<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'event_id',
        'datetime',
    ];

    protected function casts(): array
    {
        return [
            'datetime' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function pricecount(): int
    {
        $event = $this->event;

        if (! $event) {
            return 0;
        }

        $registeredAt = $this->created_at ?? now();

        if ($event->early_bird_until !== null && $registeredAt->lessThanOrEqualTo($event->early_bird_until)) {
            return (int) round((float) $event->early_bird_price);
        }

        return (int) round((float) $event->early_bird_price * (float) $event->price_multiplier);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}