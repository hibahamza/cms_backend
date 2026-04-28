<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;

class ClientAuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest.client')->except('logout', 'dashboard', 'editPassword', 'updatePassword', 'profile', 'updateProfile', 'getDeviceStatuses');
        $this->middleware('auth:client')->only('dashboard', 'editPassword', 'updatePassword', 'profile', 'updateProfile', 'getDeviceStatuses');
    }

    /**
     * Show the client login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('client.auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        \Log::info('Client login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        // Find client by email
        $client = Client::where('email', $request->email)->first();
        
        if (!$client) {
            \Log::warning('Client login failed - client not found', [
                'email' => $request->email,
                'ip' => $request->ip()
            ]);
            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->withInput($request->only('email'));
        }

        \Log::info('Client found', [
            'client_id' => $client->id,
            'email' => $client->email,
            'status' => $client->status,
            'expires_at' => $client->expires_at
        ]);
        
        // Check if client account is active and not expired
        if ($client->status === 'inactive') {
            \Log::warning('Client login failed - account inactive', [
                'client_id' => $client->id,
                'email' => $client->email
            ]);
            return back()->withErrors([
                'email' => 'Your account is currently inactive. Please contact support for assistance.',
            ])->withInput($request->only('email'))->with('account_status', 'inactive');
        }
        
        if ($client->isExpired()) {
            $daysExpired = $client->expires_at ? now()->diffInDays($client->expires_at) : 0;
            \Log::warning('Client login failed - subscription expired', [
                'client_id' => $client->id,
                'email' => $client->email,
                'expires_at' => $client->expires_at,
                'days_expired' => $daysExpired
            ]);
            return back()->withErrors([
                'email' => 'Your subscription has expired ' . $daysExpired . ' day(s) ago. Please contact support to renew your subscription.',
            ])->withInput($request->only('email'))->with('account_status', 'expired');
        }
        
        // Attempt to login
        if (Auth::guard('client')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ], $request->filled('remember'))) {
            
            $request->session()->regenerate();
            
            \Log::info('Client login successful', [
                'client_id' => $client->id,
                'email' => $client->email,
                'ip' => $request->ip()
            ]);
            
            // Authentication passed
            return redirect()->intended(route('client.dashboard'));
        }
        
        // Authentication failed
        \Log::warning('Client login failed - invalid credentials', [
            'client_id' => $client->id,
            'email' => $request->email,
            'ip' => $request->ip()
        ]);
        
        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->withInput($request->only('email', 'remember'));
    }

    /**
     * Log the client out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('client.login');
    }
    
    /**
     * Show the client dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        try {
            $client = Auth::guard('client')->user();
            
            // Get statistics for the dashboard with error handling
            $totalDevices = \App\Models\ClientMacAddress::where('client_id', $client->id)->count();
            $onlineDevices = \App\Models\ClientMacAddress::where('client_id', $client->id)
                ->where('updated_at', '>=', now()->subMinutes(1))
                ->count();
            $offlineDevices = max(0, $totalDevices - $onlineDevices);
            
            $stats = [
                'total_devices' => $totalDevices,
                'online_devices' => $onlineDevices,
                'offline_for_day' => \App\Models\ClientMacAddress::where('client_id', $client->id)
                    ->where('updated_at', '<', now()->subHours(12))
                    ->count(),
            ];
            
            // Add other statistics safely
            try {
                $stats['total_playlists'] = \App\Models\Playlist::where('client_id', $client->id)->count();
            } catch (\Exception $e) {
                $stats['total_playlists'] = 0;
                \Log::warning('Playlist model not available: ' . $e->getMessage());
            }
            
            try {
                $stats['total_locations'] = \App\Models\Location::where('client_id', $client->id)->count();
            } catch (\Exception $e) {
                $stats['total_locations'] = 0;
                \Log::warning('Location model not available: ' . $e->getMessage());
            }
            
            try {
                $stats['total_media'] = \App\Models\Media::where('client_id', $client->id)->count();
                // Calculate total media file size in bytes
                $totalSizeBytes = \App\Models\Media::where('client_id', $client->id)->sum('file_size');
                $stats['total_media_size'] = $totalSizeBytes;
                // Format size for display
                if ($totalSizeBytes >= 1073741824) { // >= 1 GB
                    $stats['total_media_size_number'] = number_format($totalSizeBytes / 1073741824, 2);
                    $stats['total_media_size_unit'] = 'GB';
                    $stats['total_media_size_formatted'] = $stats['total_media_size_number'] . ' ' . $stats['total_media_size_unit'];
                } elseif ($totalSizeBytes >= 1048576) { // >= 1 MB
                    $stats['total_media_size_number'] = number_format($totalSizeBytes / 1048576, 2);
                    $stats['total_media_size_unit'] = 'MB';
                    $stats['total_media_size_formatted'] = $stats['total_media_size_number'] . ' ' . $stats['total_media_size_unit'];
                } elseif ($totalSizeBytes >= 1024) { // >= 1 KB
                    $stats['total_media_size_number'] = number_format($totalSizeBytes / 1024, 2);
                    $stats['total_media_size_unit'] = 'KB';
                    $stats['total_media_size_formatted'] = $stats['total_media_size_number'] . ' ' . $stats['total_media_size_unit'];
                } else {
                    $stats['total_media_size_number'] = $totalSizeBytes;
                    $stats['total_media_size_unit'] = 'Bytes';
                    $stats['total_media_size_formatted'] = $stats['total_media_size_number'] . ' ' . $stats['total_media_size_unit'];
                }
            } catch (\Exception $e) {
                $stats['total_media'] = 0;
                $stats['total_media_size'] = 0;
                $stats['total_media_size_number'] = '0';
                $stats['total_media_size_unit'] = 'Bytes';
                $stats['total_media_size_formatted'] = '0 Bytes';
                \Log::warning('Media model not available: ' . $e->getMessage());
            }
            
            try {
                $stats['total_players'] = \App\Models\Player::where('client_id', $client->id)->count();
            } catch (\Exception $e) {
                $stats['total_players'] = 0;
                \Log::warning('Player model not available: ' . $e->getMessage());
            }
            
            try {
                $stats['total_messages'] = \App\Models\Message::where('client_id', $client->id)->count();
            } catch (\Exception $e) {
                $stats['total_messages'] = 0;
                \Log::warning('Message model not available: ' . $e->getMessage());
            }
            
            try {
                $stats['total_tutorials'] = \App\Models\Tutorial::where('client_id', $client->id)->count();
            } catch (\Exception $e) {
                $stats['total_tutorials'] = 0;
                \Log::warning('Tutorial model not available: ' . $e->getMessage());
            }

        // Analytics datasets
        // 1) Online vs Offline doughnut
        $analytics = [];
        $analytics['onlineOffline'] = [
            'labels' => ['Online', 'Offline'],
            'data' => [$onlineDevices, $offlineDevices],
        ];

        // 2) Devices by location (top 6)
        $byLocation = \App\Models\ClientMacAddress::selectRaw('COALESCE(NULLIF(TRIM(location), ""), "Unknown") as loc, COUNT(*) as cnt')
            ->where('client_id', $client->id)
            ->groupBy('loc')
            ->orderByDesc('cnt')
            ->limit(6)
            ->get();
        $analytics['byLocation'] = [
            'labels' => $byLocation->pluck('loc')->values()->toArray(),
            'data' => $byLocation->pluck('cnt')->values()->toArray(),
        ];

        // 3) Active devices by day (last 7 days)
        $last7 = collect(range(0, 6))->map(function ($i) { return now()->subDays(6 - $i)->format('Y-m-d'); });
        $activeCounts = \App\Models\ClientMacAddress::selectRaw('DATE(updated_at) as d, COUNT(*) as c')
            ->where('client_id', $client->id)
            ->where('updated_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('d')
            ->pluck('c', 'd');
        $analytics['activeByDay'] = [
            'labels' => $last7->map(function($d){ return \Carbon\Carbon::parse($d)->format('M d'); })->toArray(),
            'data' => $last7->map(function($d) use ($activeCounts) { return (int) ($activeCounts[$d] ?? 0); })->toArray(),
        ];
        
        // Recent devices view: derive from MACs as simple list
        $recent_devices = \App\Models\ClientMacAddress::where('client_id', $client->id)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($mac) {
                return (object) [
                    'id' => $mac->id,
                    'name' => $mac->device_name ?: $mac->mac_address,
                    'location' => $mac->location,
                    'status' => $mac->updated_at >= now()->subMinutes(1) ? 'online' : 'offline',
                    'updated_at' => $mac->updated_at,
                ];
            });
            
        // Build recent activities dynamically from client data
        $recent_activities = collect();
        // Media uploads
        $mediaUploads = \App\Models\Media::where('client_id', $client->id)
            ->latest('created_at')->limit(5)->get()->map(function($m){
                return [
                    'icon' => 'fas fa-upload',
                    'color' => 'text-primary',
                    'title' => 'Media Uploaded',
                    'description' => $m->title ?? 'New file',
                    'time' => optional($m->created_at)->diffForHumans(),
                    'ts' => optional($m->created_at)->timestamp ?? 0,
                ];
            });
        $recent_activities = $recent_activities->merge($mediaUploads);

        // Playlist assignments (devices with a playlist group and recent update)
        $assignments = \App\Models\ClientMacAddress::with('playlistGroup')
            ->where('client_id', $client->id)
            ->whereNotNull('playlist_group_id')
            ->latest('updated_at')->limit(5)->get()->map(function($d){
                return [
                    'icon' => 'fas fa-list',
                    'color' => 'text-warning',
                    'title' => 'Playlist Assigned',
                    'description' => ($d->device_name ?: $d->mac_address) . ' → ' . ($d->playlistGroup->name ?? 'Folder'),
                    'time' => optional($d->updated_at)->diffForHumans(),
                    'ts' => optional($d->updated_at)->timestamp ?? 0,
                ];
            });
        $recent_activities = $recent_activities->merge($assignments);

        // Device heartbeats (recent contacts)
        $heartbeats = \App\Models\ClientMacAddress::where('client_id', $client->id)
            ->latest('updated_at')->limit(5)->get()->map(function($d){
                return [
                    'icon' => 'fas fa-signal',
                    'color' => 'text-success',
                    'title' => 'Device Online',
                    'description' => ($d->device_name ?: $d->mac_address),
                    'time' => optional($d->updated_at)->diffForHumans(),
                    'ts' => optional($d->updated_at)->timestamp ?? 0,
                ];
            });
        $recent_activities = $recent_activities->merge($heartbeats)
            ->sortByDesc('ts')->values()->take(6)->toArray();
        
            return view('client.dashboard', compact('stats', 'recent_devices', 'recent_activities', 'analytics'));
        } catch (\Exception $e) {
            \Log::error('Client dashboard error: ' . $e->getMessage());
            
            // Return a simplified dashboard with basic info
            $client = Auth::guard('client')->user();
            $stats = [
                'total_devices' => 0,
                'online_devices' => 0,
                'offline_for_day' => 0,
                'total_playlists' => 0,
                'total_locations' => 0,
                'total_media' => 0,
                'total_media_size' => 0,
                'total_media_size_number' => '0',
                'total_media_size_unit' => 'Bytes',
                'total_media_size_formatted' => '0 Bytes',
                'total_players' => 0,
                'total_messages' => 0,
                'total_tutorials' => 0,
            ];
            
            return view('client.dashboard', compact('stats', 'recent_devices', 'recent_activities', 'analytics'))
                ->with('error', 'Dashboard data temporarily unavailable. Some features may not work properly.');
        }
    }

    /**
     * Get device statuses for real-time updates (API endpoint)
     */
    public function getDeviceStatuses()
    {
        try {
            $client = Auth::guard('client')->user();
            
            // Get current statistics
            $totalDevices = \App\Models\ClientMacAddress::where('client_id', $client->id)->count();
            $onlineDevices = \App\Models\ClientMacAddress::where('client_id', $client->id)
                ->where('updated_at', '>=', now()->subMinutes(1))
                ->count();
            $offlineDevices = max(0, $totalDevices - $onlineDevices);
            
            // Get recent devices with their current status
            $recent_devices = \App\Models\ClientMacAddress::where('client_id', $client->id)
                ->latest()
                ->limit(5)
                ->get()
                ->map(function ($mac) {
                    return [
                        'id' => $mac->id,
                        'name' => $mac->device_name ?: $mac->mac_address,
                        'location' => $mac->location,
                        'status' => $mac->updated_at >= now()->subMinutes(1) ? 'online' : 'offline',
                        'updated_at' => $mac->updated_at ? $mac->updated_at->toIso8601String() : null,
                    ];
                });
            
            return response()->json([
                'success' => true,
                'stats' => [
                    'total_devices' => $totalDevices,
                    'online_devices' => $onlineDevices,
                    'offline_devices' => $offlineDevices,
                ],
                'devices' => $recent_devices,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching device statuses: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching device statuses',
            ], 500);
        }
    }

    /**
     * Show change password form for client
     */
    public function editPassword()
    {
        return view('client.settings.password');
    }

    /**
     * Update client password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $client = Auth::guard('client')->user();

        if (!Hash::check($request->input('current_password'), $client->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update hashed password and store plain in generated_password for admin visibility per requirements
        $plain = $request->input('password');
        $client->password = Hash::make($plain);
        $client->generated_password = $plain;
        $client->save();

        return redirect()->route('client.password.edit')->with('success', 'Password updated successfully.');
    }

    /**
     * Show client profile form
     */
    public function profile()
    {
        $client = Auth::guard('client')->user();
        return view('client.profile.index', compact('client'));
    }

    /**
     * Update client profile
     */
    public function updateProfile(Request $request)
    {
        $client = Auth::guard('client')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('client.profile')->with('success', 'Profile updated successfully.');
    }
} 