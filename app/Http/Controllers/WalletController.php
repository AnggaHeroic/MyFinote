<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = WalletCategory::orderBy('name')->get();
        return view('wallets.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
        ]);

        Wallet::create($validated);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Wallet $wallet)
    {
        $categories = WalletCategory::orderBy('name')->get();

        return view('wallets.edit', compact(
            'wallet',
            'categories'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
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
        ]);

        $wallet->update($validated);

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wallet $wallet)
    {
        $wallet->delete();

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet berhasil dihapus.');
    }
}
