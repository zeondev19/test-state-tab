<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the dashboard overview.
     */
    public function index(): Response
    {
        $accounts = Account::where('is_active', true)->get();
        
        // Calculate totals
        $totalBalance = $accounts->sum('balance');
        $totalIncome = Transaction::where('type', 'credit')
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->sum('amount');
        $totalExpense = Transaction::where('type', 'debit')
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->sum('amount');
        
        // Recent transactions
        $recentTransactions = Transaction::with(['account', 'category'])
            ->orderBy('transaction_date', 'desc')
            ->limit(5)
            ->get();
        
        // Expense by category (current month)
        $expensesByCategory = Category::where('type', 'expense')
            ->withSum(['transactions' => function ($query) {
                $query->where('type', 'debit')
                    ->whereMonth('transaction_date', Carbon::now()->month);
            }], 'amount')
            ->having('transactions_sum_amount', '>', 0)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalBalance' => $totalBalance,
                'totalIncome' => $totalIncome,
                'totalExpense' => $totalExpense,
                'netFlow' => $totalIncome - $totalExpense,
            ],
            'accounts' => $accounts,
            'recentTransactions' => $recentTransactions,
            'expensesByCategory' => $expensesByCategory,
        ]);
    }
}
