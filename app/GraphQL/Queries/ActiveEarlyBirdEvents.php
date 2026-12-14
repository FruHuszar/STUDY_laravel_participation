<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

final readonly class ActiveEarlyBirdEvents
{
    public function __invoke(): array
    {
        $events = DB::select('SELECT title FROM events WHERE early_bird_until >= ?', [now()]);

        return array_column($events, 'title');
    }
}
