<div class="max-w-2xl space-y-6">
    <h1 class="text-3xl font-bold">FOOD CATEGORIES</h1>
    <form wire:submit="addCategory" class="bg-white p-6 rounded-xl border border-zinc-200 flex gap-4 items-end shadow-sm">
        <div class="flex-1">
            <flux:input label="Category Name" wire:model="name" required />
        </div>
        <flux:button type="submit" variant="primary">Add Category</flux:button>
    </form>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Category Name</th>
                    <th class="px-6 py-3">Food Items</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($categories as $cat)
                    <tr>
                        <td class="px-6 py-4">{{ $cat->id }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $cat->name }}</td>
                        <td class="px-6 py-4">{{ $cat->food_items_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
