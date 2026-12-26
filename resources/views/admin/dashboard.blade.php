<x-layouts.admin title="Dashboard Admin">
    <div class="p-6">
        <h1 class="text-3xl font-semibold mt-6 mb-6">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-sm text-gray-700">Total Event</p>
                <p class="text-3xl font-bold mt-2">{{ $totalEvents }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-sm text-gray-700">Kategori</p>
                <p class="text-3xl font-bold mt-2">{{ $totalCategories }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-sm text-gray-700">Total Transaksi</p>
                <p class="text-3xl font-bold mt-2">{{ $totalOrders }}</p>
            </div>
        </div>
    </div>
</x-layouts.admin>