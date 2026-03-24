<div class="p-6 max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Contact Management</h2>

        <!-- Flash Message -->
        @if(session('message'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('message') }}</div>
        @endif

        <!-- Search & Filter -->
        <div class="flex gap-4 mb-6">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search..." class="border p-2 rounded flex-1">
            <select wire:model.live="category_filter" class="border p-2 rounded flex-1">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Form -->
        <div class="bg-gray-50 p-4 rounded mb-6 border">
            <div class="grid grid-cols-2 gap-4">
                <input type="text" wire:model="name" placeholder="Name" class="border p-2 rounded">
                @error('name') <span class="text-red-500 text-sm col-span-2">{{ $message }}</span> @enderror
                
                <input type="email" wire:model="email" placeholder="Email" class="border p-2 rounded">
                <input type="text" wire:model="phone" placeholder="Phone" class="border p-2 rounded">
                
                <select wire:model="category_id" class="border p-2 rounded col-span-2">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                @if($isEditing)
                    <button wire:click="update" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
                    <button wire:click="resetInput" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 ml-2">Cancel</button>
                @else
                    <button wire:click="store" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save</button>
                @endif
            </div>
        </div>

        <!-- Table -->
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Email</th>
                    <th class="border p-2">Phone</th>
                    <th class="border p-2">Category</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr>
                    <td class="border p-2">{{ $contact->name }}</td>
                    <td class="border p-2">{{ $contact->email }}</td>
                    <td class="border p-2">{{ $contact->phone }}</td>
                    <td class="border p-2">{{ $contact->category->name }}</td>
                    <td class="border p-2">
                        <button wire:click="edit({{ $contact->id }})" class="text-blue-500 hover:underline">Edit</button>
                        <button wire:click="delete({{ $contact->id }})" class="text-red-500 hover:underline ml-2">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>