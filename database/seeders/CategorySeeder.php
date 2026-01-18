<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Income categories
            [
                'name' => 'Salary',
                'type' => 'income',
                'color' => '#22c55e',
                'icon' => 'briefcase',
            ],
            [
                'name' => 'Freelance',
                'type' => 'income',
                'color' => '#10b981',
                'icon' => 'laptop',
            ],
            [
                'name' => 'Investment Return',
                'type' => 'income',
                'color' => '#14b8a6',
                'icon' => 'trending-up',
            ],
            
            // Expense categories
            [
                'name' => 'Groceries',
                'type' => 'expense',
                'color' => '#f97316',
                'icon' => 'shopping-cart',
            ],
            [
                'name' => 'Utilities',
                'type' => 'expense',
                'color' => '#eab308',
                'icon' => 'zap',
            ],
            [
                'name' => 'Transport',
                'type' => 'expense',
                'color' => '#3b82f6',
                'icon' => 'car',
            ],
            [
                'name' => 'Entertainment',
                'type' => 'expense',
                'color' => '#a855f7',
                'icon' => 'film',
            ],
            [
                'name' => 'Healthcare',
                'type' => 'expense',
                'color' => '#ef4444',
                'icon' => 'heart',
            ],
            [
                'name' => 'Shopping',
                'type' => 'expense',
                'color' => '#ec4899',
                'icon' => 'shopping-bag',
            ],
            [
                'name' => 'Dining',
                'type' => 'expense',
                'color' => '#f59e0b',
                'icon' => 'utensils',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
