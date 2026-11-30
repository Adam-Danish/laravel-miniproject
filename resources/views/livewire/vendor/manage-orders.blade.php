<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold">MANAGE ORDERS</h1>
        <p class="text-zinc-500">Incoming student pre-orders for {{ $stall?->name ?? 'Your Stall' }}</p>
    </div>

    @error('payment')
        <p class="text-sm text-red-600" role="alert">{{ $message }}</p>
    @enderror

    <div class="bg-white rounded-xl border border-zinc-200 overflow-x-auto shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold text-zinc-700">
                <tr>
                    <th class="px-6 py-3" scope="col">Order ID</th>
                    <th class="px-6 py-3" scope="col">Student</th>
                    <th class="px-6 py-3" scope="col">Items</th>
                    <th class="px-6 py-3" scope="col">Pickup</th>
                    <th class="px-6 py-3" scope="col">Total</th>
                    <th class="px-6 py-3" scope="col">Status</th>
                    <th class="px-6 py-3" scope="col">Payment</th>
                    <th class="px-6 py-3" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse ($orders as $order)
                    <tr wire:key="order-{{ $order->id }}" class="hover:bg-zinc-50 {{ $selectedOrder?->id === $order->id ? 'bg-orange-50/40' : '' }}">
                        <td class="px-6 py-4 font-bold">#{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">{{ $order->user->name }}</td>
                        <td class="px-6 py-4">
                            @foreach ($order->orderItems as $item)
                                <div>{{ $item->foodItem->name }} (x{{ $item->quantity }})</div>
                            @endforeach
                        </td>
                        <td class="px-6 py-4">{{ $order->pickup_time }}</td>
                        <td class="px-6 py-4 font-semibold">RM {{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">{{ $order->status }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col items-start gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->payment_status === 'Paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $order->payment_status }}
                                </span>
                                @if ($order->payment_status === 'Unpaid' && $order->status !== 'Cancelled')
                                    <flux:button
                                        size="xs"
                                        class="whitespace-nowrap"
                                        wire:click="markAsPaid({{ $order->id }})"
                                        wire:confirm="Confirm you received payment for this order."
                                    >Mark as paid</flux:button>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <flux:button size="xs" wire:click="selectOrder({{ $order->id }})">Select</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-zinc-500">No incoming orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($selectedOrder)
        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold">SELECTED ORDER: #{{ str_pad($selectedOrder->id, 3, '0', STR_PAD_LEFT) }}</h2>
                <p class="text-sm text-zinc-600">Customer: {{ $selectedOrder->user->name }} | Pickup Time: <strong>{{ $selectedOrder->pickup_time }}</strong></p>
            </div>
            <div>
                @error('newStatus')
                    <p class="mb-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
                @if ($selectedOrder->status !== 'Cancelled')
                    @php($collectionRequiresPayment = $selectedOrder->payment_status !== 'Paid' && $selectedOrder->status !== 'Collected')
                    <div class="flex items-center gap-3">
                        <select wire:model="newStatus" aria-label="Order status" class="rounded-lg border-zinc-300 border px-3 py-2 text-sm bg-white">
                            <option value="Pending">Pending</option>
                            <option value="Preparing">Preparing</option>
                            <option value="Ready">Ready</option>
                            <option value="Collected" @disabled($collectionRequiresPayment)>Collected</option>
                        </select>
                        <flux:button wire:click="updateStatus" variant="primary" size="sm">Update Status</flux:button>
                    </div>
                    @if ($collectionRequiresPayment)
                        <p class="mt-2 text-sm text-zinc-600">Mark this order as paid before marking it as collected.</p>
                    @endif
                @endif
            </div>
        </div>
    @endif
</div>
