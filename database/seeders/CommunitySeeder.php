<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\City;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $communities = [
            [
                'city' => 'Jakarta',
                'name' => 'Jakarta Running Club',
                'category' => 'Beginner Friendly',
                'description' => 'A friendly running community for runners of all levels.',
                'location' => 'Gelora Bung Karno, Jakarta',
                'schedule' => 'Every Sunday, 06:00 AM',
                'whatsapp_url' => 'https://chat.whatsapp.com/example1',
                'instagram_url' => 'https://instagram.com/example1',
            ],
            [
                'city' => 'Bekasi',
                'name' => 'Bekasi Run Together',
                'category' => 'All Levels',
                'description' => 'A community for people who love running and staying healthy.',
                'location' => 'Summarecon Bekasi',
                'schedule' => 'Every Saturday, 06:00 AM',
                'whatsapp_url' => 'https://chat.whatsapp.com/example2',
                'instagram_url' => 'https://instagram.com/example2',
            ],
            [
                'city' => 'Bogor',
                'name' => 'Bogor Runners',
                'category' => 'Beginner Friendly',
                'description' => 'Explore Bogor while running together.',
                'location' => 'Kebun Raya Bogor',
                'schedule' => 'Every Sunday, 06:30 AM',
                'whatsapp_url' => 'https://chat.whatsapp.com/example3',
                'instagram_url' => 'https://instagram.com/example3',
            ],
            [
                'city' => 'Bandung',
                'name' => 'Bandung Running Community',
                'category' => 'Intermediate',
                'description' => 'A community focused on improving running performance.',
                'location' => 'Gasibu, Bandung',
                'schedule' => 'Every Saturday, 06:00 AM',
                'whatsapp_url' => 'https://chat.whatsapp.com/example4',
                'instagram_url' => 'https://instagram.com/example4',
            ],
        ];

        foreach ($communities as $data) {
            $city = City::where('name', $data['city'])->first();

            Community::firstOrCreate(
                ['name' => $data['name']],
                [
                    'city_id' => $city->id,
                    'category' => $data['category'],
                    'description' => $data['description'],
                    'location' => $data['location'],
                    'schedule' => $data['schedule'],
                    'whatsapp_url' => $data['whatsapp_url'],
                    'instagram_url' => $data['instagram_url'],
                ]
            );
        }
    }
}