<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(): Response
    {
        $categories = Category::withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category): Response
    {
        $category->load(['transactions' => function ($query) {
            $query->with('account')
                ->orderBy('transaction_date', 'desc')
                ->limit(20);
        }]);

        return Inertia::render('Categories/Show', [
            'category' => $category,
        ]);
    }
}
