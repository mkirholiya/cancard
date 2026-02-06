<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition()
    {
        $comments = [
            'Great product, very satisfied with my purchase!',
            'Excellent quality, exceeded my expectations.',
            'Good value for the price.',
            'Average product, could be better.',
            'Not what I expected, but it works.',
            'Absolutely love it!',
            'Decent product for the price point.',
            'Fast shipping and good packaging.',
            'The product is okay, but the shipping took too long.',
            'Perfect! Exactly as described.',
        ];

        return [
            'product_id' => Product::inRandomOrder()->value('id') ?? Product::factory(),
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'star_rating' => $this->faker->numberBetween(1, 5),
            'comments' => $this->faker->randomElement($comments),
            'status' => $this->faker->randomElement(['Active', 'Inactive']),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
