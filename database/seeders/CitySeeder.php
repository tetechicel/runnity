<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'Jakarta',
            'Bandung',
            'Surabaya',
            'Yogyakarta',
            'Semarang',
            'Malang',
            'Bogor',
            'Depok',
            'Bekasi',
        ];

        foreach ($cities as $city) {
            City::firstOrCreate([
                'name' => $city
            ]);
        }
    }
}