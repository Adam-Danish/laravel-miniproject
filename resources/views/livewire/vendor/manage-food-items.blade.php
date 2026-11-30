<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold">STALL FOOD MENU</h1>
        <p class="text-zinc-500">Add, edit, or toggle availability of your stall items</p>
    </div>
    <form wire:submit="save" class="bg-white p-6 rounded-xl border border-zinc-200 grid grid-cols-1 md:grid-cols-5 gap-4 items-end shadow-sm">
        <div>
            <label class="block text-xs font-semibold mb-1">Category</label>
            <select wire:model="category_id" class="w-full rounded-lg border-zinc-300 border px-3 py-2 text-sm bg-white">
                <option value="">Select...</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <flux:input label="Food Name" wire:model="name" required />
        <flux:input label="Price (RM)" type="number" step="0.10" wire:model="price" required />
        <flux:input label="Description" wire:model="description" />
        <flux:button type="submit" variant="primary">{{ $editingId ? 'Update Item' : 'Add Item' }}</flux:button>
    </form>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold text-zinc-700">
                <tr>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Availability</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($items as $item)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $item->name }}</td>
                        <td class="px-6 py-4">{{ $item->category->name }}</td>
                        <td class="px-6 py-4">RM {{ number_format($item->price, 2) }}</td>
                        <td class="px-6 py-4">
                            <button
                                type="button"
                                wire:click="toggleAvailability({{ $item->id }})"
                                class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->id ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-200 text-zinc-700' }}"
                            >{{ $item->availability ? 'Available' : 'Unavailable' }}</button>
                        </td>
                        <td class="px-6 py-4"><flux:button size="xs" wire:click="edit({{ $item->id }})">Edit</flux:button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
