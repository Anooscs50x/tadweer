<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // التقييم للطلبات المكتملة فقط (CON-03)
        $reviews = [[5, 'المادة مطابقة للوصف والتعامل ممتاز.'], [4, 'جيدة، واحتاجت تنظيفًا بسيطًا.']];

        foreach (Order::where('status', 'completed')->orderBy('id')->get() as $i => $order) {
            [$rating, $comment] = $reviews[$i % count($reviews)];

            $order->review()->create([
                'user_id' => $order->user_id,
                'rating' => $rating,
                'comment' => $comment,
            ]);
        }
    }
}
