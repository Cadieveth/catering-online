<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-bold mb-4">
        Total Penjualan (Paid)
    </h3>

    @if($sales->count() == 0)
        <div class="text-center text-gray-500 py-10">
            Belum ada data penjualan
        </div>
    @else
        <canvas id="salesChart" height="100"></canvas>
    @endif
</div>

@if($sales->count() > 0)
<script>
    const salesData = JSON.parse('{!! json_encode($sales) !!}');

    const labels = salesData.map(item => item.date);
    const totals = salesData.map(item => item.total);

    const ctx = document.getElementById('salesChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Penjualan',
                data: totals,
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endif
