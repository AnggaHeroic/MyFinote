<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class WalletController extends Controller
{
    public function index(): View
    {
        $wallets = Wallet::with('category')
            ->latest()
            ->get();

        $totalBalance = $wallets->sum('balance');

        return view('wallets.index', compact(
            'wallets',
            'totalBalance'
        ));
    }

    public function create(): View
    {
        $categories = WalletCategory::orderBy('name')->get();
        return view('wallets.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wallet_category_id' => [
                'required',
                'exists:wallet_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'balance' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'accent_color' => [
                'required',
                Rule::in([
                    'bg-emerald-500',
                    'bg-blue-500',
                    'bg-purple-500',
                    'bg-orange-500',
                    'bg-yellow-500',
                    'bg-red-500',
                    'bg-slate-500',
                    'bg-cyan-500',
                ]),
            ],
        ]);

        Wallet::create($validated);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet created successfully.');
    }

    public function show(string $id)
    {
        
    }

    public function edit(Wallet $wallet): View
    {
        $categories = WalletCategory::orderBy('name')->get();

        return view('wallets.edit', compact(
            'wallet',
            'categories'
        ));
    }

    public function update(Request $request, Wallet $wallet): RedirectResponse 
    {
        $validated = $request->validate([
            'wallet_category_id' => [
                'required',
                'exists:wallet_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'balance' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'accent_color' => [
                'required',
                'string',
            ],
        ]);

        $wallet->update($validated);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet updated successfully.');
    }

    public function destroy(Wallet $wallet): RedirectResponse
    {
        $wallet->delete();

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet deleted successfully.');
    }
}
