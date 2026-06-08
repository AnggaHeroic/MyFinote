<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = Transaction::where(
            'type',
            'income'
        )->sum('amount');

        $totalExpense = Transaction::where(
            'type',
            'expense'
        )->sum('amount');

        $balance =
            $totalIncome -
            $totalExpense;

        $recentTransactions = Transaction::with(
            'category'
        )
        ->latest()
        ->take(5)
        ->get();

        return view(
            'dashboard.index',
            compact(
                'totalIncome',
                'totalExpense',
                'balance',
                'recentTransactions'
            )
        );
    }
}
