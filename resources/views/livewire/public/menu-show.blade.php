<div
    class="max-w3l mx-auto bg-white rounded-xl border border-zinc-200 p-8 shadow-sm"
    x-data="{
        qty: @entangle('quantity'),
        unitPrice: {{ (float) $foodItem->price }}
    }"
>
    <div class="mb-6">
        <a href="{{ route('menu.index') }}" class="text-sm text-orange-600 hover:underline">&larr; Back to Menu</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded bg-orange-100 text-orange-800">{{ $foodItem->category->name }}</span>
            <h1 class="text-3xl font-bold mt-3">{{ $foodItem->name }}</h1>
            <p class="text-sm text-zinc-500 mt-1">Stall: <strong class="text-zinc-800">{{ $foodItem->stall->name }}</strong> ({{ $foodItem->stall->location }})</p>
            <p class="text-2xl font-bold text-orange-600 mt-4">RM {{ number_format($foodItem->price, 2) }}</p>
            <div class="mt-4">
                <h3 class="text-sm font-semibold text-zinc-700">Description</h3>
                <p class="text-sm text-zinc-600 mt-1">{{ $foodItem->description ?? 'Freshly prepared at campus canteen.' }}</p>
            </div>
        </div>
        <div class="bg-zinc-50 p-6 rounded-xl border border-zinc-200 flex flex-col justify-between">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Quantity</label>
                    <input type="number" min="1" max="20" x-model.number="qty" class="w-full rounded-lg border-zinc-300 border px-3 py-2 bg-white" />
                    @error('quantity')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Pickup Time</label>
                    <select wire:model="pickupTime" class="w-full rounded-lg border-zinc-300 border px-3 py-2 bg-white">
                        <option value="12:00 PM">12:00 PM</option>
                        <option value="12:30 PM">12:30 PM</option>
                        <option value="01:00 PM">01:00 PM</option>
                        <option value="01:30 PM">01:30 PM</option>
                        <option value="05:00 PM">05:00 PM</option>
                    </select>
                </div>
                <div class="pt-4 border-t border-zinc-200 flex justify-between items-center">
                    <span class="font-semibold text-zinc-700">Total Price:</span>
                    <span class="text-2xl font-bold text-zinc-900" x-text="'RM ' + (Math.max(1, Number(qty) || 1) * unitPrice).toFixed(2)"></span>
                </div>
            </div>
            <div class="mt-6">
                @error('order')
                    <p class="mb-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
                @if (!$foodItem->availability || $foodItem->stall->status !== 'active')
                    <p class="text-sm text-zinc-600">This item is currently unavailable for pre-order.</p>
                @else
                    @auth
                        @if (auth()->user()->role === 'student')
                            <flux:button wire:click="placeOrder" variant="primary" class="w-full">Place Pre-Order</flux:button>
                        @else
                            <p class="text-xs text-center text-zinc-500">Only student accounts can place orders.</p>
                        @endif
                    @else
                        <flux:button href="{{ route('login') }}" variant="primary" class="w-full">Log in as Student to Order</flux:button>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>
