<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * الترتيب مهم: الجداول المستقلة أولًا ثم التي تعتمد عليها.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CitySeeder::class,
            CategorySeeder::class,
            AddressSeeder::class,
            WantedItemSeeder::class,
            MaterialSeeder::class,
            MaterialImageSeeder::class,
            OrderSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
