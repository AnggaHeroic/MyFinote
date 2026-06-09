<div class="bg-white rounded-2xl shadow">
    <div class="p-6 border-b">
        <h3 class="font-semibold text-slate-700">
            Recent Transactions
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[600px]">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="p-4">
                        Category
                    </th>

                    <th class="p-4">
                        Type
                    </th>

                    <th class="p-4">
                        Amount
                    </th>

                    <th class="p-4">
                        Date
                    </th>
                </tr>
            </thead>

            <tbody>
            @forelse($recentTransactions as $transaction)
                <tr class="border-t">
                    <td class="p-4">
                        {{ $transaction->category->name }}
                    </td>

                    <td class="p-4">
                        @if($transaction->type == 'income')
                            <span
                                class="
                                bg-emerald-100
                                text-emerald-600
                                px-3
                                py-1
                                rounded-full
                                text-sm">
                                Income
                            </span>

                        @else
                            <span
                                class="
                                bg-red-100
                                text-red-600
                                px-3
                                py-1
                                rounded-full
                                text-sm">
                                Expense
                            </span>
                        @endif
                    </td>

                    <td class="p-4 font-semibold whitespace-nowrap">
                        Rp {{ number_format($transaction->amount,0,',','.') }}
                    </td>

                    <td class="p-4 text-slate-500 whitespace-nowrap">
                        {{ $transaction->transaction_date }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td
                        colspan="4"
                        class="text-center p-8 text-slate-400">
                        No transactions yet
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>