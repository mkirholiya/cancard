<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SavedForLaterItem;
use App\Models\User;
use App\Models\Product;

class SavedForLaterItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get first user for demonstration
        $user = User::first();

        if ($user) {
            // Get some sample products
            $products = Product::take(3)->get();

            foreach ($products as $product) {
                SavedForLaterItem::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'option_id' => null,
                    'qty' => 1,
                ]);
            }
        }
    }
}
