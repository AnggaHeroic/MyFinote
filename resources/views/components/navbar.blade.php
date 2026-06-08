<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-bold text-slate-800">
            {{ $title }}
        </h2>

        <p class="text-slate-500">
            {{ $subtitle }}
        </p>
    </div>

    <div class="text-slate-500">
        {{ now()->format('F Y') }}
    </div>
</div>