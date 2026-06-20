<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories = [
            ['name' => 'Philosophy', 'slug' => 'philosophy'],
            ['name' => 'Fiction', 'slug' => 'fiction'],
            ['name' => 'Economics', 'slug' => 'economics'],
            ['name' => 'History', 'slug' => 'history'],
            ['name' => 'Self Development', 'slug' => 'self-development'],
            ['name' => 'Science', 'slug' => 'science'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
