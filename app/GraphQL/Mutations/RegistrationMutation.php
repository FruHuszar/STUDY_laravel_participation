<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Registration;

final readonly class RegistrationMutation
{
    /**
     * @param  array{id: int|string}  $args
     */
    public function delete(null $_, array $args): Registration
    {
        $registration = Registration::findOrFail($args['id']);
        $registration->delete();

        return $registration;
    }

    /**
     * @param  array{id: int|string}  $args
     */
    public function restore(null $_, array $args): Registration
    {
        // Csak akkor működik, ha az App\Models\Registration használja a SoftDeletes trait-et
        $registration = Registration::withTrashed()->findOrFail($args['id']);
        $registration->restore();

        return $registration;
    }
}