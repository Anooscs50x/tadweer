<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialImageSeeder extends Seeder
{
    public function run(): void
    {
        // رسم لكل تصنيف إلى أن يرفع العارضون صورًا حقيقية
        $drawings = array_column(config('demo.categories'), 'id', 'name');

        foreach (Material::with('category')->get() as $material) {
            $material->images()->create([
                'image_path' => 'images/materials/'.$drawings[$material->category->name].'.svg',
                'is_primary' => true,
            ]);
        }
    }
}
