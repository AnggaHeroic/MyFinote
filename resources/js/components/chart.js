import Chart from 'chart.js/auto';
export function initChart() {
    const chartCanvas =
        document.getElementById(
            'cashFlowChart'
        );
    if (!chartCanvas) return;

    const income =
        Number(chartCanvas.dataset.income);
    const expense =
        Number(chartCanvas.dataset.expense);
    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels: [
                'Income',
                'Expense'
            ],

            datasets: [{
                label: 'Amount (Rp)',
                data: [
                    income,
                    expense
                ],
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}