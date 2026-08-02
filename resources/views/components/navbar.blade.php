<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    <div class="flex min-w-0 items-start gap-3 sm:items-center">

        {{-- Hamburger menu untuk mobile --}}
        <button
            type="button"
            id="openSidebar"
            class="mt-1 inline-flex shrink-0 items-center justify-center
                   rounded-xl bg-white p-2.5 text-slate-700 shadow-sm
                   ring-1 ring-slate-200 transition hover:bg-slate-50
                   lg:hidden"
            aria-label="Open sidebar">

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
                    d="M4 6h16M4 12h16M4 18h16"
                />
            </svg>

        </button>

        <div class="min-w-0">

            <h2 class="text-2xl font-bold text-slate-800 md:text-3xl">
                {{ $title }}
            </h2>

            <p class="mt-1 text-sm text-slate-500 md:text-base">
                {{ $subtitle }}
            </p>

        </div>

    </div>

    <div class="flex flex-col gap-3 sm:items-end">

        <p class="text-sm text-slate-500 md:text-base">
            {{ now()->format('F Y') }}
        </p>

        @if (trim($slot) !== '')
            <div>
                {{ $slot }}
            </div>
        @endif

    </div>

</div>