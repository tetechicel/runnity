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
            'Bekasi',
            'Bogor',
            'Bandung',
            'Yogyakarta',
            'Surabaya',
            'Tangerang',
            'Depok',
        ];

        foreach ($cities as $city) {
            City::firstOrCreate(['name' => $city]);
        }
    }
}