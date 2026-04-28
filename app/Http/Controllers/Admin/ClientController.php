<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::paginate(10);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients,email',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_website' => 'nullable|url',
            'expires_at' => 'nullable|date|after:today',
            'status' => 'nullable|in:active,inactive',
            'pendrive_path' => 'nullable|string|max:500',
            'pendrive_enabled' => 'nullable|boolean',
            'mac_addresses' => 'nullable|array',
            'mac_addresses.*.mac' => 'nullable|string|max:255',
            'mac_addresses.*.device_name' => 'nullable|string|max:255',
            'mac_addresses.*.location' => 'nullable|string|max:255',
            'mac_addresses.*.hardware_model' => 'nullable|string|max:255',
            'mac_addresses.*.software_version' => 'nullable|string|max:255',
        ]);

        // System-generate a secure password
        $plainPassword = bin2hex(random_bytes(4)) . '-' . bin2hex(random_bytes(4));
        $validated['password'] = Hash::make($plainPassword);
        
        // ensure any legacy fields are not persisted
        unset($validated['qty_of_users']);

        $client = Client::create($validated + [
            'generated_password' => $plainPassword,
            'status' => $validated['status'] ?? 'active',
            'expires_at' => $validated['expires_at'] ?? now()->addDays(365)
        ]);

        // Save MAC addresses with name and location
        $macs = collect($request->input('mac_addresses', []))
            ->filter(function ($row) {
                return is_array($row) && !empty($row['mac']);
            });

        $duplicateMacs = [];
        $successfulMacs = [];

        foreach ($macs as $row) {
            $macAddress = trim($row['mac']);
            
            // Check if MAC address already exists
            $existingMac = \App\Models\ClientMacAddress::where('mac_address', $macAddress)->first();
            
            if ($existingMac) {
                $duplicateMacs[] = $macAddress;
                continue; // Skip duplicate MAC addresses
            }
            
            try {
                \App\Models\ClientMacAddress::create([
                    'client_id' => $client->id,
                    'mac_address' => $macAddress,
                    'device_name' => isset($row['device_name']) ? trim($row['device_name']) : null,
                    'location' => isset($row['location']) ? trim($row['location']) : null,
                    'hardware_model' => $row['hardware_model'] ?? null,
                    'software_version' => $row['software_version'] ?? null,
                ]);
                $successfulMacs[] = $macAddress;
            } catch (\Exception $e) {
                $duplicateMacs[] = $macAddress;
            }
        }

        // Prepare success message
        $successMessage = 'Client created successfully.';
        if (!empty($successfulMacs)) {
            $successMessage .= ' Added ' . count($successfulMacs) . ' MAC address(es): ' . implode(', ', $successfulMacs);
        }
        
        // Add warning for duplicate MAC addresses
        if (!empty($duplicateMacs)) {
            $warningMessage = 'Warning: The following MAC addresses already exist and were skipped: ' . implode(', ', $duplicateMacs);
            return redirect()->route('admin.clients.index')
                ->with('success', $successMessage)
                ->with('warning', $warningMessage)
                ->with('generated_password', $plainPassword);
        }

        return redirect()->route('admin.clients.index')
            ->with('success', $successMessage)
            ->with('generated_password', $plainPassword);
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_website' => 'nullable|url',
            'location' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'expires_at' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
            'pendrive_path' => 'nullable|string|max:500',
            'pendrive_enabled' => 'nullable|boolean',
        ]);

        if ($request->filled('password')) {
            // Hash for auth and store plain in generated_password for admin visibility
            $plain = $request->input('password');
            $validated['password'] = Hash::make($plain);
            $validated['generated_password'] = $plain;
        } else {
            unset($validated['password']);
        }

        $client->update($validated);

        // Replace existing MAC records with submitted ones
        if ($request->has('mac_addresses')) {
            \App\Models\ClientMacAddress::where('client_id', $client->id)->delete();
            
            $macs = collect($request->input('mac_addresses', []))
                ->filter(function ($row) {
                    return is_array($row) && !empty($row['mac']);
                });

            $duplicateMacs = [];
            $successfulMacs = [];

            foreach ($macs as $row) {
                $macAddress = trim($row['mac']);
                
                // Check if MAC address already exists for other clients
                $existingMac = \App\Models\ClientMacAddress::where('mac_address', $macAddress)
                    ->where('client_id', '!=', $client->id)
                    ->first();
                
                if ($existingMac) {
                    $duplicateMacs[] = $macAddress;
                    continue; // Skip duplicate MAC addresses
                }
                
                try {
                    \App\Models\ClientMacAddress::create([
                        'client_id' => $client->id,
                        'mac_address' => $macAddress,
                        'device_name' => isset($row['device_name']) ? trim($row['device_name']) : null,
                        'location' => isset($row['location']) ? trim($row['location']) : null,
                        'hardware_model' => $row['hardware_model'] ?? null,
                        'software_version' => $row['software_version'] ?? null,
                    ]);
                    $successfulMacs[] = $macAddress;
                } catch (\Exception $e) {
                    $duplicateMacs[] = $macAddress;
                }
            }

            // Add warning for duplicate MAC addresses if any
            if (!empty($duplicateMacs)) {
                return redirect()->route('admin.clients.index')
                    ->with('success', 'Client updated successfully.')
                    ->with('warning', 'Warning: The following MAC addresses already exist for other clients and were skipped: ' . implode(', ', $duplicateMacs));
            }
        }

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', 'Client deleted successfully.');
    }

    /**
     * Toggle client status (active/inactive)
     */
    public function toggleStatus(Request $request, Client $client)
    {
        try {
            $newStatus = $client->status === 'active' ? 'inactive' : 'active';
            $client->update(['status' => $newStatus]);

            $message = $newStatus === 'active' ? 'Client activated successfully.' : 'Client deactivated successfully.';
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $newStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update client status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extend client subscription by 365 days
     */
    public function extendSubscription(Client $client)
    {
        $client->extendSubscription(365);

        return response()->json([
            'success' => true,
            'message' => 'Client subscription extended by 365 days.',
            'remaining_days' => $client->remaining_days
        ]);
    }

    /**
     * Set client expiration date
     */
    public function setExpiration(Request $request, Client $client)
    {
        $request->validate([
            'expires_at' => 'required|date|after:today'
        ]);

        $client->update([
            'expires_at' => $request->expires_at,
            'status' => 'active'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Client expiration date updated successfully.',
            'remaining_days' => $client->remaining_days
        ]);
    }

    /**
     * Get available USB drives/pendrives
     */
    public function getAvailableDrives()
    {
        $drives = [];
        
        // Windows drives
        if (PHP_OS_FAMILY === 'Windows') {
            for ($letter = 'A'; $letter <= 'Z'; $letter++) {
                $drive = $letter . ':\\';
                if (is_dir($drive) && is_readable($drive)) {
                    $drives[] = [
                        'path' => $drive,
                        'label' => $letter . ' Drive',
                        'available' => true
                    ];
                }
            }
        } else {
            // Linux/Unix - check common mount points
            $commonPaths = ['/media', '/mnt', '/run/media'];
            foreach ($commonPaths as $basePath) {
                if (is_dir($basePath)) {
                    $items = scandir($basePath);
                    foreach ($items as $item) {
                        if ($item !== '.' && $item !== '..') {
                            $fullPath = $basePath . '/' . $item;
                            if (is_dir($fullPath) && is_readable($fullPath)) {
                                $drives[] = [
                                    'path' => $fullPath,
                                    'label' => $item,
                                    'available' => true
                                ];
                            }
                        }
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'drives' => $drives
        ]);
    }

    /**
     * Scan pendrive for media files
     */
    public function scanPendrive(Request $request, Client $client)
    {
        $request->validate([
            'pendrive_path' => 'required|string',
            'enable' => 'boolean'
        ]);

        $pendrivePath = $request->pendrive_path;
        $enable = $request->boolean('enable', false);

        // Validate pendrive path
        if (!is_dir($pendrivePath) || !is_readable($pendrivePath)) {
            return response()->json([
                'success' => false,
                'message' => 'Pendrive path is not accessible or does not exist.'
            ], 400);
        }

        // Update client with pendrive settings
        $client->update([
            'pendrive_path' => $pendrivePath,
            'pendrive_enabled' => $enable,
            'pendrive_last_scan' => now()
        ]);

        // Scan for media files
        $mediaFiles = $client->getPendriveMedia();

        return response()->json([
            'success' => true,
            'message' => 'Pendrive scanned successfully.',
            'media_count' => count($mediaFiles),
            'media_files' => $mediaFiles,
            'pendrive_enabled' => $enable
        ]);
    }

    /**
     * Toggle pendrive status
     */
    public function togglePendrive(Request $request, Client $client)
    {
        $request->validate([
            'enable' => 'required|boolean'
        ]);

        $client->update([
            'pendrive_enabled' => $request->boolean('enable')
        ]);

        $message = $request->boolean('enable') 
            ? 'Pendrive enabled successfully.' 
            : 'Pendrive disabled successfully.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'pendrive_enabled' => $client->pendrive_enabled
        ]);
    }
} 