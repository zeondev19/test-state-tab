<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    /**
     * Display the reports overview.
     */
    public function index(): Response
    {
        // Monthly summary for last 6 months
        $monthlySummary = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $income = Transaction::where('type', 'credit')
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('amount');
            $expense = Transaction::where('type', 'debit')
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('amount');
            
            $monthlySummary->push([
                'month' => $date->format('M Y'),
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense,
            ]);
        }

        // Top expense categories
        $topCategories = Category::where('type', 'expense')
            ->withSum(['transactions' => function ($query) {
                $query->where('type', 'debit');
            }], 'amount')
            ->orderByDesc('transactions_sum_amount')
            ->limit(5)
            ->get();

        return Inertia::render('Reports/Index', [
            'monthlySummary' => $monthlySummary,
            'topCategories' => $topCategories,
        ]);
    }
}
