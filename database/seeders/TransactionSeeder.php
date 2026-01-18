<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = Account::all();
        $incomeCategories = Category::where('type', 'income')->get();
        $expenseCategories = Category::where('type', 'expense')->get();

        $transactions = [
            // Salary - monthly income
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $incomeCategories->where('name', 'Salary')->first()->id,
                'type' => 'credit',
                'amount' => 12000000,
                'description' => 'Monthly Salary - January 2024',
                'notes' => 'Regular monthly salary from PT. Technology Indonesia',
                'reference_number' => 'SAL-2024-001',
                'transaction_date' => Carbon::now()->subDays(15),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $incomeCategories->where('name', 'Salary')->first()->id,
                'type' => 'credit',
                'amount' => 12000000,
                'description' => 'Monthly Salary - December 2023',
                'notes' => 'Regular monthly salary from PT. Technology Indonesia',
                'reference_number' => 'SAL-2023-012',
                'transaction_date' => Carbon::now()->subDays(45),
            ],
            
            // Freelance income
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $incomeCategories->where('name', 'Freelance')->first()->id,
                'type' => 'credit',
                'amount' => 3500000,
                'description' => 'Website Development Project',
                'notes' => 'Frontend development for client ABC',
                'reference_number' => 'FRL-2024-001',
                'transaction_date' => Carbon::now()->subDays(10),
            ],
            
            // Investment return
            [
                'account_id' => $accounts->where('type', 'savings')->first()->id,
                'category_id' => $incomeCategories->where('name', 'Investment Return')->first()->id,
                'type' => 'credit',
                'amount' => 750000,
                'description' => 'Monthly Interest - Savings Account',
                'notes' => 'Interest earned on savings account',
                'reference_number' => 'INT-2024-001',
                'transaction_date' => Carbon::now()->subDays(5),
            ],
            
            // Groceries expenses
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Groceries')->first()->id,
                'type' => 'debit',
                'amount' => 850000,
                'description' => 'Weekly Groceries - Superindo',
                'notes' => 'Weekly shopping for household items',
                'reference_number' => 'GRC-2024-001',
                'transaction_date' => Carbon::now()->subDays(3),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Groceries')->first()->id,
                'type' => 'debit',
                'amount' => 650000,
                'description' => 'Weekly Groceries - Hypermart',
                'notes' => 'Weekly grocery shopping',
                'reference_number' => 'GRC-2024-002',
                'transaction_date' => Carbon::now()->subDays(10),
            ],
            
            // Utilities
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Utilities')->first()->id,
                'type' => 'debit',
                'amount' => 450000,
                'description' => 'PLN Electricity Bill - January',
                'notes' => 'Monthly electricity payment',
                'reference_number' => 'UTL-PLN-2024-001',
                'transaction_date' => Carbon::now()->subDays(7),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Utilities')->first()->id,
                'type' => 'debit',
                'amount' => 250000,
                'description' => 'PDAM Water Bill - January',
                'notes' => 'Monthly water payment',
                'reference_number' => 'UTL-PDAM-2024-001',
                'transaction_date' => Carbon::now()->subDays(7),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Utilities')->first()->id,
                'type' => 'debit',
                'amount' => 350000,
                'description' => 'Internet - IndiHome',
                'notes' => 'Monthly internet subscription',
                'reference_number' => 'UTL-NET-2024-001',
                'transaction_date' => Carbon::now()->subDays(8),
            ],
            
            // Transport
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Transport')->first()->id,
                'type' => 'debit',
                'amount' => 500000,
                'description' => 'Pertamina Fuel',
                'notes' => 'Monthly fuel for car',
                'reference_number' => 'TRP-2024-001',
                'transaction_date' => Carbon::now()->subDays(4),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Transport')->first()->id,
                'type' => 'debit',
                'amount' => 150000,
                'description' => 'Gojek/Grab Rides',
                'notes' => 'Weekly ride-hailing expenses',
                'reference_number' => 'TRP-2024-002',
                'transaction_date' => Carbon::now()->subDays(6),
            ],
            
            // Entertainment
            [
                'account_id' => $accounts->where('type', 'credit')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Entertainment')->first()->id,
                'type' => 'debit',
                'amount' => 186000,
                'description' => 'Netflix Subscription',
                'notes' => 'Monthly streaming subscription',
                'reference_number' => 'ENT-2024-001',
                'transaction_date' => Carbon::now()->subDays(12),
            ],
            [
                'account_id' => $accounts->where('type', 'credit')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Entertainment')->first()->id,
                'type' => 'debit',
                'amount' => 79000,
                'description' => 'Spotify Premium',
                'notes' => 'Monthly music subscription',
                'reference_number' => 'ENT-2024-002',
                'transaction_date' => Carbon::now()->subDays(12),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Entertainment')->first()->id,
                'type' => 'debit',
                'amount' => 350000,
                'description' => 'Cinema - CGV',
                'notes' => 'Movie tickets for family',
                'reference_number' => 'ENT-2024-003',
                'transaction_date' => Carbon::now()->subDays(2),
            ],
            
            // Healthcare
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Healthcare')->first()->id,
                'type' => 'debit',
                'amount' => 250000,
                'description' => 'Apotek K-24 - Medicine',
                'notes' => 'Monthly vitamins and medicine',
                'reference_number' => 'HLT-2024-001',
                'transaction_date' => Carbon::now()->subDays(9),
            ],
            
            // Shopping
            [
                'account_id' => $accounts->where('type', 'credit')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Shopping')->first()->id,
                'type' => 'debit',
                'amount' => 1250000,
                'description' => 'Tokopedia - Electronics',
                'notes' => 'Wireless earbuds purchase',
                'reference_number' => 'SHP-2024-001',
                'transaction_date' => Carbon::now()->subDays(14),
            ],
            [
                'account_id' => $accounts->where('type', 'credit')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Shopping')->first()->id,
                'type' => 'debit',
                'amount' => 750000,
                'description' => 'Uniqlo - Clothing',
                'notes' => 'Work shirts purchase',
                'reference_number' => 'SHP-2024-002',
                'transaction_date' => Carbon::now()->subDays(20),
            ],
            
            // Dining
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Dining')->first()->id,
                'type' => 'debit',
                'amount' => 450000,
                'description' => 'Dinner at Sate Khas Senayan',
                'notes' => 'Family dinner',
                'reference_number' => 'DIN-2024-001',
                'transaction_date' => Carbon::now()->subDays(1),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Dining')->first()->id,
                'type' => 'debit',
                'amount' => 85000,
                'description' => 'Starbucks Coffee',
                'notes' => 'Coffee meeting with client',
                'reference_number' => 'DIN-2024-002',
                'transaction_date' => Carbon::now()->subDays(3),
            ],
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $expenseCategories->where('name', 'Dining')->first()->id,
                'type' => 'debit',
                'amount' => 125000,
                'description' => 'Lunch at Food Court',
                'notes' => 'Work lunch',
                'reference_number' => 'DIN-2024-003',
                'transaction_date' => Carbon::now()->subDays(5),
            ],
            
            // Transfer between accounts
            [
                'account_id' => $accounts->where('type', 'checking')->first()->id,
                'category_id' => $incomeCategories->first()->id, // Using first income category as placeholder
                'type' => 'debit',
                'amount' => 5000000,
                'description' => 'Transfer to Savings Account',
                'notes' => 'Monthly savings transfer',
                'reference_number' => 'TRF-2024-001',
                'transaction_date' => Carbon::now()->subDays(15),
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
