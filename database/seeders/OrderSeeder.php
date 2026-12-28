<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->pluck('id');
        $materials = Material::approved()->orderBy('id')->get();
        $statuses = ['completed', 'pending', 'accepted', 'completed', 'rejected', 'cancelled'];

        foreach ($statuses as $i => $status) {
            Order::create([
                'user_id' => $customers[$i % $customers->count()],
                'material_id' => $materials[$i]->id,
                'quantity' => 1,
                'status' => $status,
                'notes' => $i === 0 ? 'ممكن الاستلام بعد العصر؟' : null,
            ]);
        }
    }
}
