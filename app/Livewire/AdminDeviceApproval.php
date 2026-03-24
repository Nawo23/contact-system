<?php

namespace App\Livewire;

use App\Models\UserDevice;
use Livewire\Component;

class AdminDeviceApproval extends Component
{
    // Approve the device
    public function approve($id)
    {
        $device = UserDevice::find($id);
        if ($device) {
            $device->update(['is_approved' => true]);
            session()->flash('message', 'Device approved successfully.');
        }
    }

    // Reject/Delete the device request
    public function reject($id)
    {
        $device = UserDevice::find($id);
        if ($device) {
            $device->delete(); // We delete the record, so the user cannot login.
            session()->flash('message', 'Device request rejected and deleted.');
        }
    }

    public function render()
    {
        // Get all devices that are NOT approved (pending)
        $devices = UserDevice::where('is_approved', false)
                    ->latest()
                    ->with('user')
                    ->get();

        return view('livewire.admin-device-approval', compact('devices'))
               ->layout('layouts.app');
    }
}