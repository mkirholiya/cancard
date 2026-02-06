<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition()
    {
        return [
            'coupon_name' => 'TEST' . $this->faker->unique()->numberBetween(100, 999),
            'discount_type' => $this->faker->randomElement(['percentage', 'fixed']),
            'coupon_discount' => $this->faker->numberBetween(5, 50),
            'maximum_discount_amount' => $this->faker->numberBetween(10, 100),
            'allow_free_shipping' => $this->faker->boolean(20),
            'start_date' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'coupon_validity' => $this->faker->dateTimeBetween('now', '+1 month'),
            'status' => true,
            'products' => null,
            'categories' => null,
            'users' => null,
            'minimum_spend' => $this->faker->numberBetween(0, 100),
            'usage_limit' => $this->faker->numberBetween(10, 100),
            'coupon_count' => $this->faker->numberBetween(1, 10),
            'used_count' => 0,
        ];
    }

    public function percentage()
    {
        return $this->state(function (array $attributes) {
            return [
                'discount_type' => 'percentage',
                'coupon_discount' => $this->faker->numberBetween(5, 50),
            ];
        });
    }

    public function fixed()
    {
        return $this->state(function (array $attributes) {
            return [
                'discount_type' => 'fixed',
                'coupon_discount' => $this->faker->numberBetween(5, 50),
            ];
        });
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => false,
            ];
        });
    }

    public function expired()
    {
        return $this->state(function (array $attributes) {
            return [
                'coupon_validity' => $this->faker->dateTimeBetween('-1 month', '-1 day'),
            ];
        });
    }

    public function future()
    {
        return $this->state(function (array $attributes) {
            return [
                'start_date' => $this->faker->dateTimeBetween('+1 day', '+1 week'),
            ];
        });
    }

    public function withMinimumSpend($amount)
    {
        return $this->state(function (array $attributes) use ($amount) {
            return [
                'minimum_spend' => $amount,
            ];
        });
    }

    public function withUsageLimit($limit)
    {
        return $this->state(function (array $attributes) use ($limit) {
            return [
                'usage_limit' => $limit,
            ];
        });
    }
}
