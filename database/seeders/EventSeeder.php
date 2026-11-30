<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'name' => 'Jakarta City Run',
                'description' => 'Experience an exciting running event in Jakarta.',
                'location' => 'Gelora Bung Karno, Jakarta',
                'event_date' => '2026-12-20 06:00:00',
                'registration_fee' => 150000,
                'payment_instructions' => 'Transfer to the official event account.',
                'poster' => null,
            ],
            [
                'name' => 'Bekasi Fun Run',
                'description' => 'A fun running event for everyone.',
                'location' => 'Summarecon Bekasi',
                'event_date' => '2026-12-27 06:00:00',
                'registration_fee' => 100000,
                'payment_instructions' => 'Transfer to the official event account.',
                'poster' => null,
            ],
            [
                'name' => 'Bogor Morning Run',
                'description' => 'Enjoy a refreshing morning run in Bogor.',
                'location' => 'Kebun Raya Bogor',
                'event_date' => '2027-01-10 06:00:00',
                'registration_fee' => 75000,
                'payment_instructions' => 'Transfer to the official event account.',
                'poster' => null,
            ],
        ];

        foreach ($events as $event) {
            Event::firstOrCreate(
                ['name' => $event['name']],
                $event
            );
        }
    }
}