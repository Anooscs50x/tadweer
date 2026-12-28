<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\City;
use App\Models\User;
use App\Models\WantedItem;
use Illuminate\Database\Seeder;

class WantedItemSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::orderBy('id')->pluck('id');
        $categories = Category::orderBy('id')->pluck('id');
        $customers = User::where('role', 'customer')->pluck('id');

        foreach (config('demo.wanted') as $i => $row) {
            WantedItem::create([
                'user_id' => $customers[$i % $customers->count()],
                'category_id' => $categories[$row[0] - 1],
                'city_id' => $cities[$row[1] - 1],
                'title' => $row[2],
                'quantity' => $row[3],
            ]);
        }
    }
}
