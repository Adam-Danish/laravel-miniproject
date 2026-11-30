<div class="space-y-6">
    <h1 class="text-3xl font-bold">ALL SYSTEM ORDERS</h1>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold">
                <tr>
                    <th class="px-6 py-3">Order ID</th>
                    <th class="px-6 py-3">Student</th>
                    <th class="px-6 py-3">Stall</th>
                    <th class="px-6 py-3">Pickup</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Payment</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($orders as $order)
                    <tr>
                        <td class="px-6 py-4 font-bold">#{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">{{ $order->user->name }}</td>
                        <td class="px-6 py-4">{{ $order->stall->name }}</td>
                        <td class="px-6 py-4">{{ $order->pickup_time }}</td>
                        <td class="px-6 py-4">RM {{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4">{{ $order->status }}</td>
                        <td class="px-6 py-4">{{ $order->payment_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
