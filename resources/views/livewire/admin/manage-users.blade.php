<div class="space-y-6">
    <h1 class="text-3xl font-bold">MANAGE USER ACCOUNTS</h1>
    <form wire:submit="createUser" class="bg-white p-6 rounded-xl border border-zinc-200 grid grid-cols-1 md:grid-cols-5 gap-4 items-end shadow-sm">
        <flux:input label="Name" wire:model="name" required />
        <flux:input label="Email" type="email" wire:model="email" required />
        <flux:input label="Password" type="password" wire:model="password" required />
        <div>
            <label for="account-role" class="block text-xs font-semibold mb-1">Role</label>
            <select id="account-role" wire:model="role" class="w-full rounded-lg border-zinc-300 border px-3 py-2 text-sm bg-white">
                <option value="vendor">Vendor</option>
                <option value="student">Student</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-red-600" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <flux:button type="submit" variant="primary">Create Account</flux:button>
    </form>
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left font-semibold">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-6 py-4">{{ $user->id }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4 uppercase text-xs font-bold">{{ $user->role }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
