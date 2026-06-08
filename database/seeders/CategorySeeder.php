<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [

        ['name' => 'Salary', 'type' => 'income'],
        ['name' => 'Freelance', 'type' => 'income'],

        ['name' => 'Food', 'type' => 'expense'],
        ['name' => 'Transport', 'type' => 'expense'],
        ['name' => 'Education', 'type' => 'expense'],

        ];

        Category::insert($categories);
    }
}
