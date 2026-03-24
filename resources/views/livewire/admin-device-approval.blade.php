<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Pending Device Approvals</h2>
    
    @if($devices->isEmpty())
        <p>No pending devices.</p>
    @else
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">User</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($devices as $device)
                <tr>
                    <td class="border p-2">{{ $device->user->name }}</td>
                    <td class="border p-2">
    <button wire:click="approve({{ $device->id }})" class="bg-green-500 text-white px-3 py-1 rounded text-xs">
        Approve
    </button>
    
    <button wire:click="reject({{ $device->id }})" class="bg-red-500 text-white px-3 py-1 rounded text-xs ml-1">
        Reject
    </button>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>