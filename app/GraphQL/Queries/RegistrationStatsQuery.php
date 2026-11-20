<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\GraphQL\Types\RegistrationType;
use App\Models\Registration;

final readonly class RegistrationStatsQuery
{
    public function totalPrice(): float
    {
        $registrationType = new RegistrationType();

        $total = Registration::with('event')->get()->sum(
            fn (Registration $registration) => $registrationType->price($registration)
        );

        return round((float) $total, 2);
    }
}