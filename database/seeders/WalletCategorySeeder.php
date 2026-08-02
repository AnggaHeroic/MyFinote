<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\WalletCategory;
use Illuminate\Database\Seeder;

class WalletCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cash',
                'icon' => 'banknotes',
                'color' => '#10B981',
            ],
            [
                'name' => 'Bank Account',
                'icon' => 'building-library',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'E-Wallet',
                'icon' => 'device-phone-mobile',
                'color' => '#F59E0B',
            ],
            [
                'name' => 'Savings',
                'icon' => 'archive-box',
                'color' => '#8B5CF6',
            ],
            [
                'name' => 'Investment',
                'icon' => 'chart-bar',
                'color' => '#06B6D4',
            ],
            [
                'name' => 'Other',
                'icon' => 'wallet',
                'color' => '#64748B',
            ],
        ];

        foreach ($categories as $category) {
            WalletCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
