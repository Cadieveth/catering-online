<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">
        Penjualan per Bulan
    </h3>

    @if($monthlySales->count() == 0)
        <div class="text-center text-gray-500 py-10">
            Belum ada data penjualan bulanan
        </div>
    @else
        <canvas id="monthlySalesChart" height="100"></canvas>
    @endif
</div>

@if($monthlySales->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function () {

    const monthlySalesData = JSON.parse('{!! json_encode($monthlySales) !!}');

    const monthLabels = [
        'Jan','Feb','Mar','Apr','Mei','Jun',
        'Jul','Agu','Sep','Okt','Nov','Des'
    ];

    const labels = monthlySalesData.map(item => monthLabels[item.month - 1]);
    const totals = monthlySalesData.map(item => item.total);

    const canvas = document.getElementById('monthlySalesChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: totals,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value =>
                            'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });

});
</script>
@endif
