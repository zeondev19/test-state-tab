<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request): Response
    {
        $query = Transaction::with(['account', 'category'])
            ->orderBy('transaction_date', 'desc');

        // Filter by type
        if ($request->has('type') && in_array($request->type, ['debit', 'credit'])) {
            $query->where('type', $request->type);
        }

        // Filter by account
        if ($request->has('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $transactions = $query->paginate(15)->withQueryString();
        
        $accounts = Account::where('is_active', true)->get(['id', 'name']);
        $categories = Category::all(['id', 'name', 'type', 'color']);

        return Inertia::render('Transactions/Index', [
            'transactions' => $transactions,
            'accounts' => $accounts,
            'categories' => $categories,
            'filters' => $request->only(['type', 'account_id', 'category_id']),
        ]);
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction): Response
    {
        $transaction->load(['account', 'category']);

        return Inertia::render('Transactions/Show', [
            'transaction' => $transaction,
        ]);
    }
}
