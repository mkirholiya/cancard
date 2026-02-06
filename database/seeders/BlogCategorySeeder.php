<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $blogcategories = [
            [
                'title' => 'Uncategorized',
                'slug' => 'uncategorized',
                'status' => 'active',
            ],
            [
                'title' => 'Industrial',
                'slug' => 'industrial',
                'status' => 'active',
            ],
            [
                'title' => 'Healthcare',
                'slug' => 'healthcare',
                'status' => 'active',
            ],
        ];

        foreach ($blogcategories as $blogcategory) {
            BlogCategory::create($blogcategory);
        }
    }
}
