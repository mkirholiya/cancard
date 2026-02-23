<?php

namespace Database\Seeders;

use App\Models\HomepageReview;
use Illuminate\Database\Seeder;

class HomepageReviewSeeder extends Seeder
{
    public function run()
    {
        $reviews = [
            [
                'customer_name' => 'Lisa M.',
                'rating' => 5,
                'review_text' => 'Cancard\'s medication tracking systems have streamlined our workflow and improved patient safety. Their solutions are reliable, easy to use, and perfectly tailored for healthcare environments.',
                'customer_image' => null,
                'status' => 1,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'David C.',
                'rating' => 5,
                'review_text' => 'We needed a secure, high-quality ID system for our department. Cancard delivered beyond expectations, offering both performance and peace of mind.',
                'customer_image' => null,
                'status' => 1,
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Priya D.',
                'rating' => 5,
                'review_text' => 'Cancard\'s metal marking and traceability systems have been a game-changer for our production line. Their technology is durable, precise, and built for industrial demands.',
                'customer_image' => null,
                'status' => 1,
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Mark T.',
                'rating' => 4,
                'review_text' => 'Implementing Cancard\'s ID solutions across our campus has been seamless. It enhanced security while improving our student and staff identification process.',
                'customer_image' => null,
                'status' => 1,
                'order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Sarah J.',
                'rating' => 5,
                'review_text' => 'The patient wristbands and ID systems from Cancard have significantly improved our patient identification accuracy. Excellent customer service and support!',
                'customer_image' => null,
                'status' => 1,
                'order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Michael R.',
                'rating' => 4,
                'review_text' => 'Outstanding metal tag embossers and labeling solutions. The equipment is robust and technical support team is always helpful when we need assistance.',
                'customer_image' => null,
                'status' => 1,
                'order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($reviews as $review) {
            HomepageReview::create($review);
        }
    }
}
