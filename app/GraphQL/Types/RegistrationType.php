<?php declare(strict_types=1);

namespace App\GraphQL\Types;

use App\Models\Registration;

final readonly class RegistrationType
{
    public function price(Registration $registration): float
    {
        $event = $registration->event;

        if (! $event) {
            return 0.0;
        }

        $registeredAt = $registration->created_at ?? now();

        if ($event->early_bird_until !== null && $registeredAt->lessThanOrEqualTo($event->early_bird_until)) {
            return round((float) $event->early_bird_price, 2);
        }

        return round((float) $event->early_bird_price * (float) $event->price_multiplier, 2);
    }
}