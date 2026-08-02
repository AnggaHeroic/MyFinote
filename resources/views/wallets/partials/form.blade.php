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