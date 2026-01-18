<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    /**
     * Display a listing of accounts.
     */
    public function index(): Response
    {
        $accounts = Account::withCount('transactions')
            ->orderBy('name')
            ->get();

        return Inertia::render('Accounts/Index', [
            'accounts' => $accounts,
        ]);
    }

    /**
     * Display the specified account.
     */
    public function show(Account $account): Response
    {
        $account->load(['transactions' => function ($query) {
            $query->with('category')
                ->orderBy('transaction_date', 'desc')
                ->limit(20);
        }]);

        return Inertia::render('Accounts/Show', [
            'account' => $account,
        ]);
    }
}
