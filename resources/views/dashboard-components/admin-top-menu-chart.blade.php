<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">
        Menu Terlaris
    </h3>

    @if($topMenus->count() == 0)
        <div class="text-center text-gray-500 py-10">
            Belum ada data penjualan
        </div>
    @else
        <canvas id="topMenuChart" height="100"></canvas>
    @endif
</div>

@if($topMenus->count() > 0)
<script>
(function () {
    const topMenuData = JSON.parse('{!! json_encode($topMenus) !!}');

    const labels = topMenuData.map(item => item.menu_name);
    const totals = topMenuData.map(item => item.total_qty);

    const ctxTopMenu = document.getElementById('topMenuChart');

    if (!ctxTopMenu) return;

    new Chart(ctxTopMenu, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Terjual',
                data: totals,
                backgroundColor: 'rgba(59, 130, 246, 0.7)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
})();
</script>
@endif
