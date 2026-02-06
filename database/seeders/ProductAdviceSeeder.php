<?php

namespace Database\Seeders;

use App\Models\ProductAdvice;
use Illuminate\Database\Seeder;

class ProductAdviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $productAdvice = [
            [
                'name' => 'John Doe',
                'message' => 'This product is amazing!',
                'email' => 'john@example.com',
                'image' => null,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'message' => 'I love using this product!',
                'email' => 'jane@example.com',
                'image' => null,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bob Johnson',
                'message' => 'I\'m not satisfied with this product.',
                'email' => 'bob@example.com',
                'image' => null,
                'status' => 'rejected',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emily Davis',
                'message' => 'This product is fantastic!',
                'email' => 'emily@example.com',
                'image' => null,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Michael Brown',
                'message' => 'I have been using this product for a while now and it\'s great.',
                'email' => 'michael@example.com',
                'image' => null,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sarah Wilson',
                'message' => 'I\'m not impressed with this product.',
                'email' => 'sarah@example.com',
                'image' => null,
                'status' => 'rejected',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Mark Thompson',
                'message' => 'This product is amazing!',
                'email' => 'mark@example.com',
                'image' => null,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sophia Davis',
                'message' => 'I love using this product!',
                'email' => 'sophia@example.com',
                'image' => null,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'William Johnson',
                'message' => 'I\'m not satisfied with this product.',
                'email' => 'william@example.com',
                'image' => null,
                'status' => 'rejected',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ava Miller',
                'message' => 'This product is fantastic!',
                'email' => 'ava@example.com',
                'image' => null,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ethan Wilson',
                'message' => 'I have been using this product for a while now and it\'s great.',
                'email' => 'ethan@example.com',
                'image' => null,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Olivia Brown',
                'message' => 'I\'m not impressed with this product.',
                'email' => 'olivia@example.com',
                'image' => null,
                'status' => 'rejected',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($productAdvice as $product) {
            ProductAdvice::create($product);
        }
    }
}
