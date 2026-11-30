<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold">ADMIN DASHBOARD OVERVIEW</h1>
        <p class="text-zinc-500">CampusBite system summary and recent pre-orders</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
            <p class="text-sm text-zinc-500">Total Users</p>
            <p class="text-3xl font-bold mt-1">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
            <p class="text-sm text-zinc-500">Total Stalls</p>
            <p class="text-3xl font-bold mt-1">{{ $totalStalls }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
            <p class="text-sm text-zinc-500">Total Orders</p>
            <p class="text-3xl font-bold mt-1">{{ $totalOrders }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-zinc-200 shadow-sm">
            <p class="text-sm text-zinc-500">Active Orders</p>
            <p class="text-3xl font-bold text-orange-600 mt-1">{{ $activeOrders }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-zinc-200 font-bold">ORDER SUMMARY</div>
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold text-zinc-700">
                <tr>
                    <th class="px-6 py-3">Order ID</th>
                    <th class="px-6 py-3">Student</th>
                    <th class="px-6 py-3">Stall</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($recentOrders as $order)
                    <tr>
                        <td class="px-6 py-4 font-bold">#{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">{{ $order->user->name }}</td>
                        <td class="px-6 py-4">{{ $order->stall->name }}</td>
                        <td class="px-6 py-4">RM {{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4">{{ $order->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
