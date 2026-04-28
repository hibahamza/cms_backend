<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::latest()->get();
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|max:255|unique:devices',
            'resolution' => 'required|string|max:255',
            'is_4k_supported' => 'boolean'
        ]);

        // Add default values for missing fields
        $validated['status'] = 'offline';
        $validated['client_id'] = null; // Set to null for now, can be assigned later
        $validated['is_4k_supported'] = $request->has('is_4k_supported'); // Convert checkbox to boolean

        Device::create($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Device created successfully.');
    }

    public function show(Device $device)
    {
        return view('devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|max:255|unique:devices,device_id,' . $device->id,
            'resolution' => 'required|string|max:255',
            'is_4k_supported' => 'boolean'
        ]);

        // Convert checkbox to boolean
        $validated['is_4k_supported'] = $request->has('is_4k_supported');

        $device->update($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', 'Device deleted successfully.');
    }

    public function updateStatus(Request $request, Device $device)
    {
        $validated = $request->validate([
            'status' => 'required|in:online,offline'
        ]);

        $device->update($validated);

        return response()->json(['message' => 'Device status updated successfully']);
    }
}
