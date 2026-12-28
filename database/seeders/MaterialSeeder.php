<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\City;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::orderBy('id')->pluck('id');
        $categories = Category::orderBy('id')->pluck('id');
        $sellers = User::where('role', 'owner')->where('name', 'not like', 'جمعية%')->pluck('id');
        $charity = User::where('name', 'like', 'جمعية%')->value('id');

        foreach (config('demo.materials') as $i => $row) {
            $address = Address::where('city_id', $cities[$row[1] - 1])->where('district', $row[10])->firstOrFail();

            Material::create([
                'user_id' => $row[8] === 'donation' ? $charity : $sellers[$i % $sellers->count()],
                'category_id' => $categories[$row[0] - 1],
                'address_id' => $address->id,
                'title' => $row[2],
                'dimensions' => $row[3],
                'description' => $row[4],
                'item_condition' => $row[5],
                'quantity' => $row[6],
                'unit' => $row[7],
                'offer_type' => $row[8],
                'price' => $row[9],
                // آخر مادتين بانتظار المراجعة لتجربة لوحة المشرف
                'status' => $i >= 10 ? 'pending' : 'approved',
            ]);
        }
    }
}
