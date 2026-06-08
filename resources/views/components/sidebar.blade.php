<aside class="w-64 bg-slate-900 text-slate-200 min-h-screen">
    <div class="p-6 border-b border-slate-800">
        <h1 class="text-2xl font-bold text-emerald-400">
            MyFinote
        </h1>

        <p class="text-sm text-slate-400">
            Personal Finance Manager
        </p>
    </div>

    <nav class="p-4 space-y-2">
    
        <a
            href="{{ route('dashboard') }}"
            class="flex items-center px-4 py-3 rounded-xl bg-emerald-500 text-white">
            Dashboard
        </a>

        <a
            href="{{ route('wallets.index') }}"
            class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800">
            Wallets
        </a>

        <a
            href="{{ route('transactions.index') }}"
            class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800">
            Transactions
        </a>

        <a
            href="{{ route('reports.index') }}"
            class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800">
            Reports
        </a>

        <a
            href="#"
            class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800">
            Settings
        </a>
    </nav>
</aside>