<div class="space-y-5">

    <div>
        <label
            for="name"
            class="block text-sm font-medium text-slate-700 mb-2">
            Wallet Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $wallet->name ?? '') }}"
            class="w-full rounded-xl border border-slate-300 px-4 py-3
                   focus:border-emerald-500 focus:ring-emerald-500"
            placeholder="Example: BCA, GoPay, Cash"
            required>

        @error('name')
            <p class="mt-2 text-sm text-red-500">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label
            for="wallet_category_id"
            class="block text-sm font-medium text-slate-700 mb-2">
            Wallet Category
        </label>

        <select
            id="wallet_category_id"
            name="wallet_category_id"
            class="w-full rounded-xl border border-slate-300 px-4 py-3
                   focus:border-emerald-500 focus:ring-emerald-500"
            required>

            <option value="">
                Select category
            </option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(
                        old(
                            'wallet_category_id',
                            $wallet->wallet_category_id ?? ''
                        ) == $category->id
                    )>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('wallet_category_id')
            <p class="mt-2 text-sm text-red-500">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label
            for="balance"
            class="block text-sm font-medium text-slate-700 mb-2">
            Initial Balance
        </label>

        <input
            type="number"
            id="balance"
            name="balance"
            value="{{ old('balance', $wallet->balance ?? 0) }}"
            min="0"
            step="0.01"
            class="w-full rounded-xl border border-slate-300 px-4 py-3
                   focus:border-emerald-500 focus:ring-emerald-500"
            required>

        @error('balance')
            <p class="mt-2 text-sm text-red-500">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
    <label class="mb-3 block text-sm font-medium text-slate-700">
        Accent Color
    </label>

    @php
        $colors = [
            'bg-emerald-500' => 'Emerald',
            'bg-blue-500' => 'Blue',
            'bg-purple-500' => 'Purple',
            'bg-orange-500' => 'Orange',
            'bg-yellow-500' => 'Yellow',
            'bg-red-500' => 'Red',
            'bg-slate-500' => 'Slate',
            'bg-cyan-500' => 'Cyan',
        ];
    @endphp

    <div class="flex flex-wrap gap-4">
        @foreach($colors as $class => $name)
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="accent_color"
                    value="{{ $class }}"
                    class="peer sr-only"
                    {{ old('accent_color', $wallet->accent_color ?? 'bg-emerald-500') == $class ? 'checked' : '' }}>

                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full
                           {{ $class }}
                           ring-2 ring-transparent
                           transition-all duration-200
                           hover:scale-110
                           peer-checked:ring-slate-900">

                    <svg
                        class="hidden h-5 w-5 text-white peer-checked:block"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="3"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <p class="mt-2 text-center text-xs text-slate-500">
                    {{ $name }}
                </p>
            </label>
        @endforeach
    </div>
</div>

    <div>
        <label
            for="description"
            class="block text-sm font-medium text-slate-700 mb-2">
            Description
        </label>

        <textarea
            id="description"
            name="description"
            rows="4"
            class="w-full rounded-xl border border-slate-300 px-4 py-3
                   focus:border-emerald-500 focus:ring-emerald-500"
            placeholder="Optional description">{{ old('description', $wallet->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-2 text-sm text-red-500">
                {{ $message }}
            </p>
        @enderror
    </div>

</div>