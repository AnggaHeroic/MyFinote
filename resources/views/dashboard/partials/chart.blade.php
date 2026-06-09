<div class="bg-white rounded-2xl p-4 md:p-6 shadow">
    <h3 class="font-semibold text-slate-700 mb-4">
        Monthly Cash Flow
    </h3>

    <div class="h-64 md:h-80">
        <canvas
            id="cashFlowChart"
            data-income="{{ $totalIncome }}"
            data-expense="{{ $totalExpense }}">
        </canvas>
    </div>
</div>