<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\LayoutController;
use App\Http\Controllers\ContentCreationController;
use App\Http\Controllers\DataFeedController;
use App\Http\Controllers\PlaylistGroupController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Client\ClientAuthController;
use App\Http\Controllers\Client\ClientMediaController;
use App\Http\Controllers\Client\ClientMediaFolderController;
use App\Http\Controllers\MediaFolderController;
use App\Http\Controllers\PendriveController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// Public (no auth) media APIs by MAC
// Public API Routes (no authentication required)
// Handle CORS preflight
Route::options('/api/devices/{mac}/media', function(){
    return response('OK', 200)->withHeaders([
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => '*',
    ]);
});
Route::get('/api/devices/{mac}/media', [\App\Http\Controllers\Client\ClientMediaController::class, 'publicGetDeviceMediaByMac']);
Route::match(['GET','HEAD'], '/media/devices/{mac}/{media}', [\App\Http\Controllers\Client\ClientMediaController::class, 'publicPreviewByMac'])->name('public.media.preview.mac');
// Web Display Page for Media Player (like Flutter app)
Route::get('/display', [\App\Http\Controllers\Client\ClientMediaController::class, 'displayPlayer'])->name('public.display.player');
Route::get('/display/{mac}', [\App\Http\Controllers\Client\ClientMediaController::class, 'displayPlayer'])->name('public.display.player.mac');

// Pendrive API routes
Route::get('/api/pendrive/{clientId}/media', [PendriveController::class, 'getMedia']);
Route::get('/api/pendrive/{clientId}/{encodedPath}', [PendriveController::class, 'serveFile']);
Route::get('/api/pendrive/mac/{mac}/media', [PendriveController::class, 'getMediaByMac']);

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Client Auth Routes
Route::prefix('client')->name('client.')->group(function () {
    Route::get('/login', [ClientAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ClientAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');
    
    // Client Protected Routes
    Route::middleware(['auth:client', 'check.client.status'])->group(function () {
        Route::get('/dashboard', [ClientAuthController::class, 'dashboard'])->name('dashboard');
        
        // API endpoint for real-time device status updates
        Route::get('/api/device-statuses', [ClientAuthController::class, 'getDeviceStatuses'])->name('api.device-statuses');
        
        // Profile
        Route::get('/profile', [ClientAuthController::class, 'profile'])->name('profile');
        Route::post('/profile', [ClientAuthController::class, 'updateProfile'])->name('profile.update');
        
        // Change Password
        Route::get('/settings/password', [ClientAuthController::class, 'editPassword'])->name('password.edit');
        Route::post('/settings/password', [ClientAuthController::class, 'updatePassword'])->name('password.update');
        
        // Media Routes for clients
        Route::get('/media', [ClientMediaController::class, 'index'])->name('media.index');
        Route::get('/media/create', [ClientMediaController::class, 'create'])->name('media.create');
        Route::post('/media', [ClientMediaController::class, 'store'])->name('media.store');
        Route::get('/media/{media}', [ClientMediaController::class, 'show'])->name('media.show');
        Route::get('/media/{media}/edit', [ClientMediaController::class, 'edit'])->name('media.edit');
        Route::put('/media/{media}', [ClientMediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [ClientMediaController::class, 'destroy'])->name('media.destroy');
        Route::post('/media/upload', [ClientMediaController::class, 'upload'])->name('media.upload');
        
        // Media Folder Routes for clients
        Route::post('/api/folders', [ClientMediaFolderController::class, 'store'])->name('folders.store');
        Route::get('/api/folders', [ClientMediaFolderController::class, 'index'])->name('folders.index');
        Route::get('/api/folders/{id}', [ClientMediaFolderController::class, 'show'])->name('folders.show');
        Route::put('/api/folders/{id}', [ClientMediaFolderController::class, 'update'])->name('folders.update');
        Route::delete('/api/folders/{id}', [ClientMediaFolderController::class, 'destroy'])->name('folders.destroy');
        Route::get('/api/clients/{client}/folders', [ClientMediaFolderController::class, 'getClientFolders'])->name('folders.client-folders');
        Route::get('/api/player-folders/{player}', [ClientMediaFolderController::class, 'getPlayerFolders'])->name('folders.player-folders');
        
        // Client-specific API endpoints
        Route::get('/api/media/clients', [ClientMediaController::class, 'getClientFolders'])->name('media.clients');
        Route::get('/api/media/client-media', [ClientMediaController::class, 'getClientMedia'])->name('media.client-media');
        Route::get('/api/media/player-media/{player}', [ClientMediaController::class, 'getPlayerMedia'])->name('media.player-media');
        // Media by MAC-assigned folder
        Route::get('/api/devices/{mac}/media', [ClientMediaController::class, 'getDeviceMediaByMac'])->name('media.by-mac');
        Route::get('/media/preview/{media}', [ClientMediaController::class, 'preview'])->name('media.preview');
        
        // Client Messages Routes
        Route::resource('messages', \App\Http\Controllers\Client\ClientMessageController::class)->names([
            'index' => 'messages.index',
            'create' => 'messages.create',
            'store' => 'messages.store',
            'show' => 'messages.show',
            'edit' => 'messages.edit',
            'update' => 'messages.update',
            'destroy' => 'messages.destroy'
        ]);
        
        // Client Tutorials Routes
        Route::resource('tutorials', \App\Http\Controllers\Client\ClientTutorialController::class)->names([
            'index' => 'tutorials.index',
            'create' => 'tutorials.create',
            'store' => 'tutorials.store',
            'show' => 'tutorials.show',
            'edit' => 'tutorials.edit',
            'update' => 'tutorials.update',
            'destroy' => 'tutorials.destroy'
        ]);
        
        // Client Locations Routes
        Route::get('/locations', [\App\Http\Controllers\Client\ClientLocationController::class, 'index'])->name('locations.index');
        Route::get('/locations/create', [\App\Http\Controllers\Client\ClientLocationController::class, 'create'])->name('locations.create');
        Route::post('/locations', [\App\Http\Controllers\Client\ClientLocationController::class, 'store'])->name('locations.store');
        Route::get('/locations/{location}', [\App\Http\Controllers\Client\ClientLocationController::class, 'show'])->name('locations.show');
        Route::put('/locations/{location}', [\App\Http\Controllers\Client\ClientLocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [\App\Http\Controllers\Client\ClientLocationController::class, 'destroy'])->name('locations.destroy');
        
        // Client Layouts Routes
        Route::get('/layouts', [\App\Http\Controllers\Client\ClientLayoutController::class, 'index'])->name('layouts.index');
        Route::get('/layouts/create', [\App\Http\Controllers\Client\ClientLayoutController::class, 'create'])->name('layouts.create');
        Route::post('/layouts', [\App\Http\Controllers\Client\ClientLayoutController::class, 'store'])->name('layouts.store');
        Route::get('/layouts/{layout}', [\App\Http\Controllers\Client\ClientLayoutController::class, 'show'])->name('layouts.show');
        Route::get('/layouts/{layout}/edit', [\App\Http\Controllers\Client\ClientLayoutController::class, 'edit'])->name('layouts.edit');
        Route::put('/layouts/{layout}', [\App\Http\Controllers\Client\ClientLayoutController::class, 'update'])->name('layouts.update');
        Route::delete('/layouts/{layout}', [\App\Http\Controllers\Client\ClientLayoutController::class, 'destroy'])->name('layouts.destroy');
        
        // Client Content Creation Routes
        Route::get('/content-creation', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'index'])->name('content-creation.index');
        Route::get('/content-creation/create', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'create'])->name('content-creation.create');
        Route::post('/content-creation', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'store'])->name('content-creation.store');
        Route::get('/content-creation/{content}', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'show'])->name('content-creation.show');
        Route::put('/content-creation/{content}', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'update'])->name('content-creation.update');
        Route::delete('/content-creation/{content}', [\App\Http\Controllers\Client\ClientContentCreationController::class, 'destroy'])->name('content-creation.destroy');
        
        // Client Data Feeds Routes
        Route::resource('data-feeds', \App\Http\Controllers\Client\ClientDataFeedController::class)->names([
            'index' => 'data-feeds.index',
            'create' => 'data-feeds.create',
            'store' => 'data-feeds.store',
            'show' => 'data-feeds.show',
            'edit' => 'data-feeds.edit',
            'update' => 'data-feeds.update',
            'destroy' => 'data-feeds.destroy'
        ]);
        
        // Client Playlist Groups Routes
        Route::resource('playlist-groups', \App\Http\Controllers\Client\ClientPlaylistGroupController::class)->names([
            'index' => 'playlist-groups.index',
            'create' => 'playlist-groups.create',
            'store' => 'playlist-groups.store',
            'show' => 'playlist-groups.show',
            'edit' => 'playlist-groups.edit',
            'update' => 'playlist-groups.update',
            'destroy' => 'playlist-groups.destroy'
        ]);
        
        // Client Playlists Routes
        Route::resource('playlists', \App\Http\Controllers\Client\ClientPlaylistController::class)->names([
            'index' => 'playlists.index',
            'create' => 'playlists.create',
            'store' => 'playlists.store',
            'show' => 'playlists.show',
            'edit' => 'playlists.edit',
            'update' => 'playlists.update',
            'destroy' => 'playlists.destroy'
        ]);
        Route::post('playlists/{playlist}/assign', [\App\Http\Controllers\Client\ClientPlaylistController::class, 'assignToDevice'])->name('playlists.assign');
        Route::post('playlists/{playlist}/media', [\App\Http\Controllers\Client\ClientPlaylistController::class, 'addMedia'])->name('playlists.addMedia');
        Route::delete('playlists/{playlist}/media/{media}', [\App\Http\Controllers\Client\ClientPlaylistController::class, 'removeMedia'])->name('playlists.removeMedia');
        
        // Client Players Routes
        Route::resource('players', \App\Http\Controllers\Client\ClientPlayerController::class)->names([
            'index' => 'players.index',
            'create' => 'players.create',
            'store' => 'players.store',
            'show' => 'players.show',
            'edit' => 'players.edit',
            'update' => 'players.update',
            'destroy' => 'players.destroy'
        ]);
        // Online devices list
        Route::get('players-online', [\App\Http\Controllers\Client\ClientPlayerController::class, 'online'])->name('players.online');
        // Schedule assignment for MAC-based devices
        Route::put('players/{mac}/schedule', function(\Illuminate\Http\Request $request, $mac){
            $client = \Illuminate\Support\Facades\Auth::guard('client')->user();
            $device = \App\Models\ClientMacAddress::where('client_id',$client->id)->findOrFail($mac);
            $pg = $request->input('playlist_group_id');
            $device->update(['playlist_group_id' => ($pg === null || $pg === '' ? null : $pg)]);
            return redirect()->back()->with('success','Schedule saved');
        })->name('players.schedule');

        // JSON: list playlist groups for current client (id, name)
        Route::get('/api/playlist-groups', function(){
            $client = \Illuminate\Support\Facades\Auth::guard('client')->user();
            $groups = \App\Models\PlaylistGroup::where('client_id', $client->id)
                ->select('id','name')
                ->orderBy('name')
                ->get();
            return response()->json(['data' => $groups]);
        })->name('api.playlist-groups');

        // Client Devices Routes
        Route::resource('devices', \App\Http\Controllers\Client\ClientDeviceController::class)->names([
            'index' => 'devices.index',
            'create' => 'devices.create',
            'store' => 'devices.store',
            'show' => 'devices.show',
            'edit' => 'devices.edit',
            'update' => 'devices.update',
            'destroy' => 'devices.destroy'
        ]);
    });
});

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Device Routes
    Route::resource('devices', DeviceController::class);
    Route::post('devices/{device}/status', [DeviceController::class, 'updateStatus'])->name('devices.status');
    
    // Media Routes - Only available to non-admin/non-superadmin users
    Route::middleware(['client.only'])->group(function () {
        Route::resource('media', MediaController::class);
        Route::post('media/upload', [MediaController::class, 'upload'])->name('media.upload');
        Route::get('api/media/clients', [MediaController::class, 'getClientFolders'])->name('media.clients');
        Route::get('api/media/clients/{client}/media', [MediaController::class, 'getClientMedia'])->name('media.client-media');
        Route::get('api/media/clients/{client}/players/{player}/media', [MediaController::class, 'getPlayerMedia'])->name('media.player-media');
        
        // Media Folder Routes
        Route::post('api/folders', [MediaFolderController::class, 'store'])->name('folders.store');
        Route::get('api/folders', [MediaFolderController::class, 'index'])->name('folders.index');
        Route::get('api/folders/{id}', [MediaFolderController::class, 'show'])->name('folders.show');
        Route::put('api/folders/{id}', [MediaFolderController::class, 'update'])->name('folders.update');
        Route::delete('api/folders/{id}', [MediaFolderController::class, 'destroy'])->name('folders.destroy');
        Route::get('api/clients/{client}/folders', [MediaFolderController::class, 'getClientFolders'])->name('folders.client-folders');
        Route::get('api/clients/{client}/players/{player}/folders', [MediaFolderController::class, 'getPlayerFolders'])->name('folders.player-folders');
    });
    
    // Playlist Routes
    Route::resource('playlists', PlaylistController::class);
    Route::post('playlists/{playlist}/assign', [PlaylistController::class, 'assignToDevice'])->name('playlists.assign');
    Route::post('playlists/{playlist}/media', [PlaylistController::class, 'addMedia'])->name('playlists.addMedia');
    Route::delete('playlists/{playlist}/media/{media}', [PlaylistController::class, 'removeMedia'])->name('playlists.removeMedia');

    // Messages
    Route::resource('messages', MessageController::class);
    
    // Tutorials
    Route::resource('tutorials', TutorialController::class);
    
    // Locations
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
    Route::get('/locations/{location}', [LocationController::class, 'show'])->name('locations.show');
    Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
    
    // Players - Redirect to admin version for admins
    Route::get('/players', function() {
        if (auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin') {
            return redirect()->route('admin.players.index');
        }
        return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
    })->name('players.index');
    

    // Layouts
    Route::get('/layouts', [LayoutController::class, 'index'])->name('layouts.index');
    Route::get('/layouts/create', [LayoutController::class, 'create'])->name('layouts.create');
    Route::post('/layouts', [LayoutController::class, 'store'])->name('layouts.store');
    Route::get('/layouts/{layout}', [LayoutController::class, 'show'])->name('layouts.show');
    Route::put('/layouts/{layout}', [LayoutController::class, 'update'])->name('layouts.update');
    Route::delete('/layouts/{layout}', [LayoutController::class, 'destroy'])->name('layouts.destroy');
    
    // Content Creation
    Route::get('/content-creation', [ContentCreationController::class, 'index'])->name('content-creation.index');
    Route::get('/content-creation/create', [ContentCreationController::class, 'create'])->name('content-creation.create');
    Route::post('/content-creation', [ContentCreationController::class, 'store'])->name('content-creation.store');
    Route::get('/content-creation/{content}', [ContentCreationController::class, 'show'])->name('content-creation.show');
    Route::put('/content-creation/{content}', [ContentCreationController::class, 'update'])->name('content-creation.update');
    Route::delete('/content-creation/{content}', [ContentCreationController::class, 'destroy'])->name('content-creation.destroy');
    
    // Data Feeds
    Route::resource('data-feeds', DataFeedController::class);
    
    // Playlist Groups
    Route::resource('playlist-groups', PlaylistGroupController::class);
    
    // Activities
    Route::resource('activities', ActivityController::class);
    
    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    
    // Admin Routes - Only accessible to users with admin role
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        
        // Client Management
        Route::resource('clients', ClientController::class);
        Route::post('clients/{client}/toggle-status', [ClientController::class, 'toggleStatus'])->name('clients.toggle-status');
        Route::post('clients/{client}/extend-subscription', [ClientController::class, 'extendSubscription'])->name('clients.extend-subscription');
        Route::post('clients/{client}/set-expiration', [ClientController::class, 'setExpiration'])->name('clients.set-expiration');
        
        // Pendrive Management
        Route::get('pendrive/drives', [ClientController::class, 'getAvailableDrives'])->name('pendrive.drives');
        Route::post('clients/{client}/pendrive/scan', [ClientController::class, 'scanPendrive'])->name('clients.pendrive.scan');
        Route::post('clients/{client}/pendrive/toggle', [ClientController::class, 'togglePendrive'])->name('clients.pendrive.toggle');
        
        // User Management
        Route::resource('users', UserController::class);
        
        // Player Management
        Route::resource('players', \App\Http\Controllers\Admin\PlayerController::class);
    });
    
    // SuperAdmin Routes - Only accessible to users with superadmin role
    Route::middleware(['superadmin'])->prefix('admin')->name('admin.')->group(function () {
        // Add superadmin-only routes here if needed
    });
});
