<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\ClientMacAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDeviceController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $devices = ClientMacAddress::where('client_id', $client->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('client.devices.index', compact('devices'));
    }

    public function create()
    {
        return view('client.devices.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|max:255|unique:devices,device_id',
            'resolution' => 'required|string|max:255',
            'is_4k_supported' => 'boolean'
        ]);

        // Add client_id and default values
        $validated['client_id'] = $client->id;
        $validated['status'] = 'offline';
        $validated['is_4k_supported'] = $request->has('is_4k_supported');

        Device::create($validated);

        return redirect()->route('client.devices.index')
            ->with('success', 'Device created successfully.');
    }

    public function show(Device $device)
    {
        $client = Auth::guard('client')->user();
        if ($device->client_id !== $client->id) {
            abort(403);
        }
        return view('client.devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        $client = Auth::guard('client')->user();
        if ($device->client_id !== $client->id) {
            abort(403);
        }
        return view('client.devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $client = Auth::guard('client')->user();
        if ($device->client_id !== $client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|max:255|unique:devices,device_id,' . $device->id,
            'resolution' => 'required|string|max:255',
            'is_4k_supported' => 'boolean'
        ]);

        // Convert checkbox to boolean
        $validated['is_4k_supported'] = $request->has('is_4k_supported');

        $device->update($validated);

        return redirect()->route('client.devices.index')
            ->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $client = Auth::guard('client')->user();
        if ($device->client_id !== $client->id) {
            abort(403);
        }
        $device->delete();

        return redirect()->route('client.devices.index')
            ->with('success', 'Device deleted successfully.');
    }
}

