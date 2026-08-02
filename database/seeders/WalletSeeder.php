<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Wallet;
use App\Models\WalletCategory;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cashCategory = WalletCategory::where('name', 'Cash')->first();

        if (! $cashCategory) {
            return;
        }

        Wallet::firstOrCreate(
            [
                'name' => 'Cash',
                'wallet_category_id' => $cashCategory->id,
            ],
            [
                'balance' => 0,
                'description' => 'Default cash wallet',
            ]
        );
    }
}
