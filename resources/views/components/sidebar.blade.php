@php
    $menus = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'active' => 'dashboard',
        ],
        [
            'label' => 'Wallets',
            'route' => 'wallets.index',
            'active' => 'wallets.*',
        ],
        [
            'label' => 'Transactions',
            'route' => 'transactions.index',
            'active' => 'transactions.*',
        ],
        [
            'label' => 'Reports',
            'route' => 'reports.index',
            'active' => 'reports.*',
        ],
    ];
@endphp

{{-- Mobile overlay --}}
<div
    id="sidebarOverlay"
    class="fixed inset-0 z-40 hidden bg-slate-950/60 lg:hidden">
</div>

{{-- Mobile sidebar --}}
<aside
    id="mobileSidebar"
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-72
           -translate-x-full flex-col overflow-y-auto
           bg-slate-900 text-slate-200 shadow-xl
           transition-transform duration-300 ease-in-out lg:hidden">

    <div
        class="flex items-start justify-between
               border-b border-slate-800 p-6">

        <div>

            <h1 class="text-2xl font-bold text-emerald-400">
                MyFinote
            </h1>

            <p class="text-sm text-slate-400">
                Personal Finance Manager
            </p>

        </div>

        <button
            type="button"
            id="closeSidebar"
            class="rounded-lg p-2 text-slate-400
                   transition hover:bg-slate-800 hover:text-white"
            aria-label="Close sidebar">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 18 18 6M6 6l12 12"
                />
            </svg>

        </button>

    </div>

    <nav class="space-y-2 p-4">

        @foreach($menus as $menu)

            <a
                href="{{ route($menu['route']) }}"
                class="block rounded-xl px-4 py-3 transition
                    {{ request()->routeIs($menu['active'])
                        ? 'bg-emerald-500 font-medium text-white'
                        : 'text-slate-200 hover:bg-slate-800 hover:text-white'
                    }}">

                {{ $menu['label'] }}

            </a>

        @endforeach

        <a
            href="#"
            class="block rounded-xl px-4 py-3
                   text-slate-200 transition
                   hover:bg-slate-800 hover:text-white">

            Settings

        </a>

    </nav>

</aside>

{{-- Desktop sidebar --}}
<aside
    class="hidden h-screen w-64 shrink-0 flex-col
           overflow-y-auto bg-slate-900 text-slate-200 lg:flex">

    <div class="border-b border-slate-800 p-6">

        <h1 class="text-2xl font-bold text-emerald-400">
            MyFinote
        </h1>

        <p class="text-sm text-slate-400">
            Personal Finance Manager
        </p>

    </div>

    <nav class="space-y-2 p-4">

        @foreach($menus as $menu)

            <a
                href="{{ route($menu['route']) }}"
                class="block rounded-xl px-4 py-3 transition
                    {{ request()->routeIs($menu['active'])
                        ? 'bg-emerald-500 font-medium text-white'
                        : 'text-slate-200 hover:bg-slate-800 hover:text-white'
                    }}">

                {{ $menu['label'] }}

            </a>

        @endforeach

        <a
            href="#"
            class="block rounded-xl px-4 py-3
                   text-slate-200 transition
                   hover:bg-slate-800 hover:text-white">

            Settings

        </a>

    </nav>

</aside>