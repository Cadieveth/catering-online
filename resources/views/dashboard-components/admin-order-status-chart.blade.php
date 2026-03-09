<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">
        Status Order
    </h3>

    @if($statusOrders->count() == 0)
        <div class="text-center text-gray-500 py-10">
            Belum ada data order
        </div>
    @else
        <canvas id="orderStatusChart" height="240"></canvas>
    @endif
</div>

@if($statusOrders->count() > 0)
<script>
(function () {
    const rawData = JSON.parse('{!! json_encode($statusOrders) !!}');

    const labels = rawData.map(item => item.status.toUpperCase());
    const totals = rawData.map(item => item.total);

    const ctx = document.getElementById('orderStatusChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: totals,
                backgroundColor: [
                    'rgba(251, 191, 36, 0.8)', // pending - kuning
                    'rgba(34, 197, 94, 0.8)'  // paid - hijau
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
})();
</script>
@endif
