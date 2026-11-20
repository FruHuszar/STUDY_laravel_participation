<?php declare(strict_types=1);

namespace App\GraphQL\Types;

use App\Models\Event;

final readonly class EventType
{
    public function totalRevenue(Event $event): float
    {
        $registrationType = new RegistrationType();

        $total = $event->registrations->sum(
            fn ($registration) => $registrationType->price($registration)
        );

        return round((float) $total, 2);
    }
}