<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('demo.cities') as $city) {
            City::create(['name' => $city['name']]);
        }
    }
}
