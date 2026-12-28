<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\City;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::orderBy('id')->pluck('id');

        foreach (config('demo.materials') as $row) {
            Address::firstOrCreate([
                'city_id' => $cities[$row[1] - 1],
                'district' => $row[10],
            ]);
        }
    }
}
