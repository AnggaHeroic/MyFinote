@php

$dashboardActive =
    request()->routeIs('dashboard');

$walletActive =
    request()->routeIs('wallets.*');

$transactionActive =
    request()->routeIs('transactions.*');

$reportActive =
    request()->routeIs('reports.*');

@endphp

{{-- Overlay Mobile --}}
<div
    id="sidebarOverlay"
    class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden">
</div>

{{-- Sidebar Mobile --}}
<aside
    id="mobileSidebar"
    class="
        fixed
        top-0
        left-0
        z-50
        h-screen
        w-64
        bg-slate-900
        text-slate-200
        transform
        -translate-x-full
        transition-transform
        duration-300
        lg:hidden
    ">

    <div class="flex items-center justify-between p-6 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-bold text-emerald-400">
                MyFinote
            </h1>

            <p class="text-sm text-slate-400">
                Personal Finance Manager
            </p>
        </div>

        <button id="closeSidebar">
            ✕
        </button>
    </div>

    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}"
            class="block px-4 py-3 rounded-xl {{ $dashboardActive
            ? 'bg-emerald-500 text-white'
            : 'hover:bg-slate-800 text-slate-200' }}">
            Dashboard
        </a>

        <a href="{{ route('wallets.index') }}"
            class="block px-4 py-3 rounded-xl {{ $walletActive
            ? 'bg-emerald-500 text-white'
            : 'hover:bg-slate-800 text-slate-200' }}">
            Wallets
        </a>

        <a href="{{ route('transactions.index') }}"
            class="block px-4 py-3 rounded-xl {{ $transactionActive
            ? 'bg-emerald-500 text-white'
            : 'hover:bg-slate-800 text-slate-200' }}">
            Transactions
        </a>

        <a href="{{ route('reports.index') }}"
            class="block px-4 py-3 rounded-xl {{ $reportActive
            ? 'bg-emerald-500 text-white'
            : 'hover:bg-slate-800 text-slate-200' }}">
            Reports
        </a>
    </nav>
</aside>

{{-- Sidebar Desktop --}}
<aside
    class="
        hidden
        lg:flex
        flex-col
        w-64
        h-screen
        bg-slate-900
        text-slate-200
        flex-shrink-0
        overflow-y-auto
    ">

    <div class="p-6 border-b border-slate-800">
        <h1 class="text-2xl font-bold text-emerald-400">
            MyFinote
        </h1>

        <p class="text-sm text-slate-400">
            Personal Finance Manager
        </p>
    </div>

    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}"
            class="block px-4 py-3 rounded-xl bg-emerald-500 text-white">
            Dashboard
        </a>

        <a href="{{ route('wallets.index') }}"
            class="block px-4 py-3 rounded-xl hover:bg-slate-800">
            Wallets
        </a>

        <a href="{{ route('transactions.index') }}"
            class="block px-4 py-3 rounded-xl hover:bg-slate-800">
            Transactions
        </a>

        <a href="{{ route('reports.index') }}"
            class="block px-4 py-3 rounded-xl hover:bg-slate-800">
            Reports
        </a>
    </nav>
</aside>