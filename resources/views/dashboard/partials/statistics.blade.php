<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <x-stat-card
        title="Total Income"
        :value="'Rp '.number_format($totalIncome,0,',','.')"
        textColor="text-emerald-600"
    />

    <x-stat-card
        title="Total Expense"
        :value="'Rp '.number_format($totalExpense,0,',','.')"
        textColor="text-red-500"
    />
</div>