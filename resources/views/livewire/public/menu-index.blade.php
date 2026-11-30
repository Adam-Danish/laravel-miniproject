<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">FOOD MENU</h1>
            <p class="text-zinc-500">Browse available food from active campus stalls</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search food..." />
            <select wire:model.live="categoryId" class="rounded-lg border-zinc-300 text-sm px-3 py-2 bg-white border">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($foodItems as $item)
            <div class="bg-white rounded-xl border border-zinc-200 p-5 flex flex-col justify-between shadow-sm">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium px-2 py-0.5 rounded bg-zinc-100 text-zinc-700">{{ $item->category->name }}</span>
                        <span class="text-xs text-zinc-500">{{ $item->stall->name }}</span>
                    </div>
                    <h2 class="text-lg font-bold text-zinc-900">{{ $item->name }}</h2>
                    <p class="text-sm text-zinc-500 mt-1 line-clamp-2">{{ $item->description }}</p>
                </div>
                <div class="mt-4 pt-4 border-t border-zinc-100 flex items-center justify-between">
                    <span class="text-lg font-bold text-orange-600">RM {{ number_format($item->price, 2) }}</span>
                    <flux:button href="{{ route('menu.show', $item) }}" size="sm" variant="primary">View Details</flux:button>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-zinc-200 text-zinc-500">No matching food items found.</div>
        @endforelse
    </div>
    <div>{{ $foodItems->links() }}</div>
</div>
