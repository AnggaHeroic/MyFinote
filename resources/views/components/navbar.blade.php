<div class="flex items-center justify-between">
    <div class="flex items-center gap-4">
        <button
            id="openSidebar"
            class="
                lg:hidden
                bg-white
                p-2
                rounded-lg
                shadow
            ">
            ☰
        </button>

        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800">
                {{ $title }}
            </h2>

            <p class="text-sm md:text-base text-slate-500">
                {{ $subtitle }}
            </p>
        </div>
    </div>

    <div class="hidden md:block text-slate-500">
        {{ now()->format('F Y') }}
    </div>
</div>