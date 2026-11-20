<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EventRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        // Biztosítunk legalább 2 felhasználót a regisztrációkhoz
        $users = User::count() >= 2
            ? User::take(5)->get()
            : User::factory()->count(3)->create();

        // 1. Esemény: Early bird aktív még egy hétig (10 000 Ft, szorzó 1.5 -> későbbi ár 15 000 Ft)
        $event1 = Event::create([
            'title' => 'Laravel & GraphQL Workshop',
            'early_bird_price' => 10000,
            'price_multiplier' => 1.5,
            'early_bird_until' => Carbon::now()->addDays(7),
        ]);

        // Early bird időszakon belüli regisztráció (ma készült, határidő +7 nap) -> 10 000
        $reg1 = Registration::create([
            'user_id' => $users[0]->id,
            'event_id' => $event1->id,
            'datetime' => Carbon::now()->addDays(14),
        ]);
        $reg1->forceFill(['created_at' => Carbon::now()->subHours(2)])->save();

        // 2. Esemény: Early bird már lejárt 5 napja (8 000 Ft, szorzó 1.25 -> későbbi ár 10 000 Ft)
        $event2 = Event::create([
            'title' => 'Backend Architecture Meetup',
            'early_bird_price' => 8000,
            'price_multiplier' => 1.25,
            'early_bird_until' => Carbon::now()->subDays(5),
        ]);

        // Ez még early bird alatt regisztrált (10 nappal ezelőtt, határidő -5 nap) -> 8 000
        $reg2Early = Registration::create([
            'user_id' => $users[0]->id,
            'event_id' => $event2->id,
            'datetime' => Carbon::now()->addDays(10),
        ]);
        $reg2Early->forceFill(['created_at' => Carbon::now()->subDays(10)])->save();

        // Ez már early bird UTÁN regisztrált (ma, határidő -5 nap) -> 8 000 * 1.25 = 10 000
        $reg2Late = Registration::create([
            'user_id' => $users[1]->id,
            'event_id' => $event2->id,
            'datetime' => Carbon::now()->addDays(10),
        ]);
        $reg2Late->forceFill(['created_at' => Carbon::now()])->save();

        // 3. Esemény: Nincs early_bird_until megadva (mindig szorzott ár: 5 000 * 2.0 = 10 000)
        $event3 = Event::create([
            'title' => 'PHP Konferenciapass',
            'early_bird_price' => 5000,
            'price_multiplier' => 2.0,
            'early_bird_until' => null,
        ]);

        $reg3 = Registration::create([
            'user_id' => $users[1]->id,
            'event_id' => $event3->id,
            'datetime' => Carbon::now()->addMonth(),
        ]);
        $reg3->forceFill(['created_at' => Carbon::now()->subDay()])->save();
    }
}