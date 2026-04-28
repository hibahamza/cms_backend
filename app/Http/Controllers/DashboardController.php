<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Media;
use App\Models\Playlist;
use App\Models\Activity;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        // Get total counts
        $totalDevices = Device::count();
        $totalMedia = Media::count();
        $totalPlaylists = Playlist::count();
        $activeDevices = Device::where('status', 'online')->count();

        // Get recent activities
        $recentActivities = Activity::latest()
            ->take(10)
            ->get();

        // Calculate storage usage
        $storageUsage = 0;
        try {
            if (Storage::disk('public')->exists('media')) {
                $totalStorage = Storage::disk('public')->size('media');
                $maxStorage = 1024 * 1024 * 1024; // 1GB in bytes
                $storageUsage = round(($totalStorage / $maxStorage) * 100);
            }
        } catch (\Exception $e) {
            // Log the error but don't break the dashboard
            \Log::error('Error calculating storage usage: ' . $e->getMessage());
        }

        // Get active connections (simplified for now)
        $activeConnections = $activeDevices;

        // Get last backup time (simplified for now)
        $lastBackup = now()->subHours(12);

        return view('dashboard', compact(
            'totalDevices',
            'totalMedia',
            'totalPlaylists',
            'activeDevices',
            'recentActivities',
            'storageUsage',
            'activeConnections',
            'lastBackup'
        ));
    }

    public function adminDashboard()
    {
        try {
            // Get admin-specific statistics with error handling
            $totalClients = Client::count();
            $activeClients = Client::where('status', 'active')->count();
            $inactiveClients = Client::where('status', 'inactive')->count();
            $totalUsers = User::count();
            
            // Try to get device and media counts safely
            $totalDevices = 0;
            $totalMedia = 0;
            $activeDevices = 0;
            
            try {
                $totalDevices = Device::count();
                $activeDevices = Device::where('status', 'online')->count();
            } catch (\Exception $e) {
                \Log::warning('Device model not available: ' . $e->getMessage());
            }
            
            try {
                $totalMedia = Media::count();
            } catch (\Exception $e) {
                \Log::warning('Media model not available: ' . $e->getMessage());
            }

            // Get clients with pendrive enabled
            $clientsWithPendrive = Client::where('pendrive_enabled', true)->count();

            // Get recent activities safely
            $recentActivities = collect();
            try {
                $recentActivities = Activity::latest()->take(10)->get();
            } catch (\Exception $e) {
                \Log::warning('Activity model not available: ' . $e->getMessage());
            }

            // Get recent clients
            $recentClients = Client::latest()->take(5)->get();

            // Calculate storage usage
            $storageUsage = 0;
            try {
                if (Storage::disk('public')->exists('media')) {
                    $totalStorage = Storage::disk('public')->size('media');
                    $maxStorage = 5 * 1024 * 1024 * 1024; // 5GB in bytes
                    $storageUsage = round(($totalStorage / $maxStorage) * 100);
                }
            } catch (\Exception $e) {
                \Log::error('Error calculating storage usage: ' . $e->getMessage());
            }

            // Get active connections
            $activeConnections = $activeDevices;

            // Get last backup time
            $lastBackup = now()->subHours(12);

            return view('admin.dashboard', compact(
                'totalClients',
                'activeClients',
                'inactiveClients',
                'totalUsers',
                'totalDevices',
                'totalMedia',
                'activeDevices',
                'clientsWithPendrive',
                'recentActivities',
                'recentClients',
                'storageUsage',
                'activeConnections',
                'lastBackup'
            ));
        } catch (\Exception $e) {
            \Log::error('Admin dashboard error: ' . $e->getMessage());
            
            // Provide default values for all variables in case of error
            $totalClients = $totalClients ?? 0;
            $activeClients = $activeClients ?? 0;
            $inactiveClients = $inactiveClients ?? 0;
            $totalUsers = $totalUsers ?? 0;
            $totalDevices = $totalDevices ?? 0;
            $totalMedia = $totalMedia ?? 0;
            $activeDevices = $activeDevices ?? 0;
            $clientsWithPendrive = $clientsWithPendrive ?? 0;
            $recentActivities = $recentActivities ?? collect();
            $recentClients = $recentClients ?? collect();
            $storageUsage = $storageUsage ?? 0;
            $activeConnections = $activeConnections ?? 0;
            $lastBackup = $lastBackup ?? now()->subYears(1); // Set to 1 year ago if not available
            
            // Return the main dashboard with error message
            return view('admin.dashboard', compact(
                'totalClients',
                'activeClients',
                'inactiveClients',
                'totalUsers',
                'totalDevices',
                'totalMedia',
                'activeDevices',
                'clientsWithPendrive',
                'recentActivities',
                'recentClients',
                'storageUsage',
                'activeConnections',
                'lastBackup'
            ))->with('error', 'Dashboard data temporarily unavailable. Some features may not work properly.');
        }
    }
} 