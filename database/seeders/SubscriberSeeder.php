<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscriber;

class SubscriberSeeder extends Seeder
{
    public function run()
    {
        $subscribers = [
            [
                'email' => 'example@gmail.com',
                'status' => true,
            ],
            [
                'email' => 'example@google.com',
                'status' => true,
            ],
        ];

        foreach ($subscribers as $subscriber) {
            Subscriber::create($subscriber);
        }
    }
}
