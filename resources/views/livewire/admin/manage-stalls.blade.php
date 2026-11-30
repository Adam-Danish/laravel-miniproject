<div class="space-y-6">
    <h1 class="text-3xl font-bold">MANAGE FOOD STALLS</h1>
    <form wire:submit="createStall" class="bg-white p-6 rounded-xl border border-zinc-200 grid grid-cols-1 md:grid-cols-4 gap-4 items-end shadow-sm">
        <div>
            <label class="block text-xs font-semibold mb-1">Vendor Account</label>
            <select wire:model="user_id" class="w-full rounded-lg border-zinc-300 border px-3 py-2 text-sm bg-white">
                <option value="">Select Vendor...</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->id }}">{{ $v->name }}</option>
                @endforeach
            </select>
        </div>
        <flux:input label="Stall Name" wire:model="name" required />
        <flux:input label="Location" wire:model="location" required />
        <flux:button type="submit" variant="primary">Register Stall</flux:button>
    </form>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold">
                <tr>
                    <th class="px-6 py-3">Stall Name</th>
                    <th class="px-6 py-3">Vendor</th>
                    <th class="px-6 py-3">Location</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($stalls as $stall)
                    <tr>
                        <td class="px-6 py-4 font-semibold">{{ $stall->name }}</td>
                        <td class="px-6 py-4">{{ $stall->user->name }}</td>
                        <td class="px-6 py-4">{{ $stall->location }}</td>
                        <td class="px-6 py-4 uppercase text-xs font-bold">{{ $stall->status }}</td>
                        <td class="px-6 py-4"><flux:button size="xs" wire:click="toggleStatus({{ $stall->id }})">Toggle Active/Inactive</flux:button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
