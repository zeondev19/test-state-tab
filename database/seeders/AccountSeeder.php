<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'BCA Checking',
                'type' => 'checking',
                'balance' => 15750000.00,
                'currency' => 'IDR',
                'account_number' => '1234567890',
                'bank_name' => 'Bank Central Asia',
                'is_active' => true,
            ],
            [
                'name' => 'Mandiri Savings',
                'type' => 'savings',
                'balance' => 45000000.00,
                'currency' => 'IDR',
                'account_number' => '0987654321',
                'bank_name' => 'Bank Mandiri',
                'is_active' => true,
            ],
            [
                'name' => 'BNI Credit Card',
                'type' => 'credit',
                'balance' => -3250000.00, // negative = credit card debt
                'currency' => 'IDR',
                'account_number' => '4111111122223333',
                'bank_name' => 'Bank Negara Indonesia',
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $account) {
            Account::create($account);
        }
    }
}
