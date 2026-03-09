<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-bold">Panel Admin</h3>
    <p>Selamat datang, {{ Auth::user()->name }}! Anda memiliki kendali penuh hari ini.</p>
</div>

<div class="flex w-full">
    <div class="w-2/3 mr-5">
        <div class="mb-5">@include('dashboard-components.admin-sales-chart')</div>
        <div class="mb-5">@include('dashboard-components.admin-monthly-sales-chart')</div>
        <div>@include('dashboard-components.admin-top-menu-chart')</div>
    </div>
    <div class="w-1/3">
        @include('dashboard-components.admin-order-status-chart')
    </div>
</div>