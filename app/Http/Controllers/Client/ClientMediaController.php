<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Client;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\MediaFolder;
use App\Models\ClientMacAddress;
use App\Models\Layout;
use App\Models\PlaylistGroup;

class ClientMediaController extends Controller
{
    public function index()
    {
        // Get the current client
        $client = Auth::guard('client')->user();
        
        // Get media for this client
        $clientMedia = Media::where('client_id', $client->id)
                           ->whereNull('player_id')
                           ->get();
        
        // Get client's players - temporarily just return empty array since client_id is missing
        $players = []; // Don't rely on players relationship until migration runs
        
        return view('client.media.index', [
            'clients' => [$client],
            'rootMedia' => $clientMedia,
            'isClientView' => true
        ]);
    }
    
    public function create()
    {
        return view('client.media.create');
    }
    
    public function store(Request $request)
    {
        try {
            $client = Auth::guard('client')->user();
            
            $validated = $request->validate([
                'title' => 'nullable|string|max:255',
                'file' => 'required|file',
                'is_4k' => 'nullable',
                'player_id' => 'nullable',
                'folder_id' => 'nullable'
            ]);
            
            // Always set client_id to current client
            $validated['client_id'] = $client->id;
            // Normalize checkbox to boolean 0/1
            $validated['is_4k'] = $request->has('is_4k') ? 1 : 0;
            
            // Handle folder path if folder_id is provided
            if ($request->has('folder_id') && $request->folder_id) {
                $folder = MediaFolder::find($request->folder_id);
                if ($folder && $folder->client_id == $client->id) {
                    $validated['folder_path'] = $folder->path;
                }
            } else {
                // Ensure folder_path is null if no folder is selected
                $validated['folder_path'] = null;
            }
            
            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
                // Store inside folder path if provided
                $storageDir = 'media';
                if (!empty($validated['folder_path'])) {
                    $storageDir .= '/' . trim($validated['folder_path'], '/');
                }
                $filePath = $file->storeAs($storageDir, $fileName, 'public');
                
                // Set file path and metadata
                $validated['file_path'] = $filePath;
                $validated['file_name'] = $file->getClientOriginalName();
                $validated['file_size'] = $file->getSize();
                $validated['file_type'] = $file->getMimeType();
            }
            
            // Create the media record
            Media::create($validated);
            
            return redirect()->route('client.media.index')
                ->with('success', 'Media uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error uploading media: ' . $e->getMessage());
        }
    }
    
    public function show(Media $media)
    {
        $client = Auth::guard('client')->user();
        
        // Make sure the media belongs to this client
        if ($media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.media.show', compact('media'));
    }
    
    public function edit(Media $media)
    {
        $client = Auth::guard('client')->user();
        
        // Make sure the media belongs to this client
        if ($media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.media.edit', compact('media'));
    }
    
    public function update(Request $request, Media $media)
    {
        $client = Auth::guard('client')->user();
        
        // Make sure the media belongs to this client
        if ($media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_4k' => 'boolean'
        ]);
        
        $media->update($validated);
        
        return redirect()->route('client.media.index')
            ->with('success', 'Media updated successfully.');
    }
    
    public function destroy(Request $request, Media $media)
    {
        $client = Auth::guard('client')->user();
        
        // Make sure the media belongs to this client
        if ($media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }
        $media->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('client.media.index')
            ->with('success', 'Media deleted successfully.');
    }
    
    public function upload(Request $request)
    {
        try {
            $client = Auth::guard('client')->user();
            
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'file' => 'required|file',
                'is_4k' => 'nullable',
                'player_id' => 'nullable|exists:players,id',
                'folder_id' => 'nullable|exists:media_folders,id'
            ]);
            
            // Always set client_id to current client
            $validated['client_id'] = $client->id;
            // Normalize checkbox to boolean 0/1
            $validated['is_4k'] = $request->has('is_4k') ? 1 : 0;
            
            // Handle folder path if folder_id is provided
            if ($request->has('folder_id') && $request->folder_id) {
                $folder = MediaFolder::find($request->folder_id);
                if ($folder && $folder->client_id == $client->id) {
                    $validated['folder_path'] = $folder->path;
                }
            } else {
                // Ensure folder_path is null if no folder is selected
                $validated['folder_path'] = null;
            }
            
            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
                // Store inside folder path if provided
                $storageDir = 'media';
                if (!empty($validated['folder_path'])) {
                    $storageDir .= '/' . trim($validated['folder_path'], '/');
                }
                $filePath = $file->storeAs($storageDir, $fileName, 'public');
                
                // Set file path and metadata
                $validated['file_path'] = $filePath;
                $validated['file_name'] = $file->getClientOriginalName();
                $validated['file_size'] = $file->getSize();
                $validated['file_type'] = $file->getMimeType();
            }
            
            // Default title if missing
            if (empty($validated['title'])) {
                $validated['title'] = pathinfo($validated['file_name'] ?? 'Untitled', PATHINFO_FILENAME);
            }
            // Create the media record
            $media = Media::create($validated);
            
            return response()->json($media, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Stream media file for preview/download, ensuring it belongs to the client.
     */
    public function preview(Media $media)
    {
        $client = Auth::guard('client')->user();
        if ($media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        if (!Storage::disk('public')->exists($media->file_path)) {
            abort(404);
        }
        return Storage::disk('public')->response($media->file_path);
    }

    /**
     * Get client folders
     */
    public function getClientFolders(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $clientFolders = MediaFolder::where('client_id', $client->id)
                                 ->whereNull('player_id')
                                 ->get();
                                 
        return response()->json([
            'folders' => $clientFolders
        ]);
    }
    
    /**
     * Get client media
     */
    public function getClientMedia(Request $request, $clientId = null)
    {
        $client = Auth::guard('client')->user();
        
        // Only allow the client to view their own media
        if ($clientId && $clientId != $client->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $query = Media::where('client_id', $client->id)
                     ->whereNull('player_id');

        // Optional type filter: images or videos
        if ($request->filled('type')) {
            $type = strtolower($request->input('type'));
            if ($type === 'images') {
                $query->where('file_type', 'like', 'image/%');
            } elseif ($type === 'videos') {
                $query->where('file_type', 'like', 'video/%');
            }
        }
                     
        // Filter by folder if specified
        if ($request->has('folder_id') && $request->folder_id) {
            $folderId = $request->input('folder_id');
            
            // Get the folder path from the MediaFolder model
            $folder = MediaFolder::find($folderId);
            if ($folder) {
                $query->where('folder_path', $folder->path);
            }
        } else {
            // If no folder specified, only show media not in any folder (grouped)
            $query->where(function ($q) {
                $q->whereNull('folder_path')->orWhere('folder_path', '');
            });
        }
        $media = $query->orderBy('created_at', 'desc')->get();
        // Attach preview URL via route to bypass Apache symlink restrictions
        $media->transform(function ($m) {
            $m->preview_url = route('client.media.preview', ['media' => $m->id]);
            return $m;
        });
            
        return response()->json($media);
    }

    /**
     * Get player media
     */
    public function getPlayerMedia(Request $request, $player)
    {
        $client = Auth::guard('client')->user();
        
        $query = Media::where('client_id', $client->id);
        
        if ($player) {
            $query->where('player_id', $player);
        }
        
        // Optional type filter: images or videos
        if ($request->filled('type')) {
            $type = strtolower($request->input('type'));
            if ($type === 'images') {
                $query->where('file_type', 'like', 'image/%');
            } elseif ($type === 'videos') {
                $query->where('file_type', 'like', 'video/%');
            }
        }

        // Filter by folder if specified
        if ($request->has('folder_id') && $request->folder_id) {
            $folderId = $request->input('folder_id');
            
            // Get the folder path from the MediaFolder model
            $folder = MediaFolder::find($folderId);
            if ($folder) {
                $query->where('folder_path', $folder->path);
            }
        } else {
            // If no folder specified, only show media not in any folder (grouped)
            $query->where(function ($q) {
                $q->whereNull('folder_path')->orWhere('folder_path', '');
            });
        }
        $media = $query->orderBy('created_at', 'desc')->get();
        $media->transform(function ($m) {
            $m->preview_url = route('client.media.preview', ['media' => $m->id]);
            return $m;
        });
            
        return response()->json($media);
    }

    /**
     * Return media (images/videos) for the folder assigned to a MAC device.
     * Route: GET client/api/devices/{mac}/media?type=images|videos|all
     */
    public function getDeviceMediaByMac(Request $request, string $mac)
    {
        $client = Auth::guard('client')->user();
        // Find the device by MAC for this client
        $device = ClientMacAddress::where('client_id', $client->id)
            ->where('mac_address', $mac)
            ->firstOrFail();

        // If no playlist group assigned, return empty
        if (!$device->playlist_group_id) {
            return response()->json([]);
        }

        // Find the folder whose name matches the playlist group name for this client
        $group = PlaylistGroup::where('client_id', $client->id)
            ->where('id', $device->playlist_group_id)
            ->first();

        if (!$group) {
            return response()->json([]);
        }

        $folder = MediaFolder::where('client_id', $client->id)
            ->where('name', $group->name)
            ->first();

        if (!$folder) {
            return response()->json([]);
        }

        $query = Media::where('client_id', $client->id)
            ->where('folder_path', $folder->path)
            ->orderBy('created_at', 'desc');

        // Optional file type filter
        $type = strtolower((string) $request->query('type', 'all'));
        if ($type === 'images') {
            $query->where('file_type', 'like', 'image/%');
        } elseif ($type === 'videos') {
            $query->where('file_type', 'like', 'video/%');
        }

        $media = $query->get()->map(function ($m) {
            return [
                'id' => $m->id,
                'title' => $m->title,
                'file_type' => $m->file_type,
                'file_size' => (int) $m->file_size,
                'folder_path' => $m->folder_path,
                'preview_url' => route('client.media.preview', ['media' => $m->id]),
                'download_url' => route('client.media.preview', ['media' => $m->id]),
                'updated_at' => $m->updated_at?->toDateTimeString(),
            ];
        });

        return response()->json(['data' => $media]);
    }

    /**
     * PUBLIC: Return media list for MAC device's assigned folder (no auth required).
     * Route: GET /public/api/devices/{mac}/media?type=images|videos|all
     */
    public function publicGetDeviceMediaByMac(Request $request, string $mac)
    {
        $device = ClientMacAddress::where('mac_address', $mac)->firstOrFail();
        // Mark heartbeat (online signal)
        $device->touch();

        // If playlist group is assigned, restrict strictly to that folder
        if ($device->playlist_group_id) {
            $group = PlaylistGroup::where('client_id', $device->client_id)
                ->where('id', $device->playlist_group_id)
                ->first();
            if (!$group) {
                return response()->json(['data' => []]);
            }
            $folder = MediaFolder::where('client_id', $device->client_id)
                ->where('name', $group->name)
                ->first();
            if (!$folder) {
                return response()->json(['data' => []]);
            }
            $query = Media::where('client_id', $device->client_id)
                ->where('folder_path', $folder->path)
                ->orderBy('created_at', 'desc');
        } else {
            // No playlist assigned: only show client root media (no folder)
            $query = Media::where('client_id', $device->client_id)
                ->where(function($q){ $q->whereNull('folder_path')->orWhere('folder_path',''); })
                ->orderBy('created_at', 'desc');
        }
        $type = strtolower((string) $request->query('type', 'all'));
        if ($type === 'images') {
            $query->where('file_type', 'like', 'image/%');
        } elseif ($type === 'videos') {
            $query->where('file_type', 'like', 'video/%');
        }
        $media = $query->get()->map(function ($m) use ($mac) {
            return [
                'id' => $m->id,
                'title' => $m->title,
                'file_type' => $m->file_type,
                'file_size' => (int) $m->file_size,
                // Encode MAC to ensure safe URL for Android TV players
                'preview_url' => url('/media/devices/' . rawurlencode($mac) . '/' . $m->id),
                'updated_at' => $m->updated_at?->toDateTimeString(),
            ];
        });

        // Add pendrive media if client has pendrive enabled
        $client = $device->client;
        if ($client->hasPendriveAccess()) {
            $pendriveMedia = $client->getPendriveMedia();
            
            // Filter pendrive media by type if requested
            if ($type === 'images') {
                $pendriveMedia = array_filter($pendriveMedia, function($m) {
                    return str_starts_with($m['file_type'], 'image/');
                });
            } elseif ($type === 'videos') {
                $pendriveMedia = array_filter($pendriveMedia, function($m) {
                    return str_starts_with($m['file_type'], 'video/');
                });
            }
            
            // Merge pendrive media with regular media
            $media = $media->concat(collect($pendriveMedia));
        }

        // Sort combined media by updated_at
        $media = $media->sortByDesc('updated_at')->values();

        return response()
            ->json(['data' => $media])
            ->withHeaders([
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
                'Access-Control-Allow-Headers' => '*',
            ]);
    }

    /**
     * PUBLIC: Stream media file if it belongs to the folder assigned to the given MAC device.
     * Route: GET /public/media/devices/{mac}/{media}
     */
    public function publicPreviewByMac(string $mac, Media $media)
    {
        $device = ClientMacAddress::where('mac_address', $mac)->firstOrFail();
        // Mark heartbeat (online signal)
        $device->touch();

        // Always require media to belong to the same client
        if ($media->client_id != $device->client_id) {
            abort(404);
        }

        if ($device->playlist_group_id) {
            // When a folder is assigned, enforce that the media is inside that folder
            $group = PlaylistGroup::where('client_id', $device->client_id)
                ->where('id', $device->playlist_group_id)
                ->first();
            if (!$group) {
                abort(404);
            }
            $folder = MediaFolder::where('client_id', $device->client_id)
                ->where('name', $group->name)
                ->first();
            if (!$folder || $media->folder_path !== $folder->path) {
                abort(404);
            }
        }
        if (!Storage::disk('public')->exists($media->file_path)) {
            // Log the missing file for debugging
            \Log::error('Media file not found', [
                'media_id' => $media->id,
                'file_path' => $media->file_path,
                'title' => $media->title,
                'mac' => $mac,
                'client_id' => $device->client_id
            ]);
            
            // List available files for debugging
            $availableFiles = Storage::disk('public')->files('media');
            \Log::info('Available media files', $availableFiles);
            
            abort(404);
        }
        // Byte-range streaming for video support
        $fullPath = Storage::disk('public')->path($media->file_path);
        $size = filesize($fullPath);
        $start = 0;
        $end = $size - 1;
        $status = 200;

        $rangeHeader = request()->header('Range') ?: request()->header('HTTP_RANGE');
        if ($rangeHeader && preg_match('/bytes=([0-9]+)-([0-9]*)/i', $rangeHeader, $matches)) {
            $start = intval($matches[1]);
            if (isset($matches[2]) && $matches[2] !== '') {
                $end = intval($matches[2]);
            }
            if ($end >= $size) {
                $end = $size - 1;
            }
            if ($start > $end || $start > $size - 1) {
                abort(416);
            }
            $status = 206;
        }

        $length = $end - $start + 1;
        $mime = $media->file_type ?: mime_content_type($fullPath) ?: 'application/octet-stream';

        $stream = fopen($fullPath, 'rb');
        if ($start > 0) {
            fseek($stream, $start);
        }

        // Log request diagnostics for Android TV debugging
        \Log::info('Media preview request', [
            'mac' => $mac,
            'media_id' => $media->id,
            'method' => request()->method(),
            'ua' => request()->header('User-Agent'),
            'range' => $rangeHeader,
            'status' => $status,
            'start' => $start,
            'end' => $end,
            'size' => $size,
        ]);

        // Handle HEAD: return headers only
        if (request()->isMethod('head')) {
            return response('', $status, (function() use ($mime, $length, $status, $start, $end, $size) {
                $headers = [
                    'Content-Type' => $mime,
                    'Accept-Ranges' => 'bytes',
                    'Content-Length' => (string) $length,
                    'Cache-Control' => 'public, max-age=0',
                    'Access-Control-Allow-Origin' => '*',
                    'Access-Control-Allow-Methods' => 'GET, OPTIONS, HEAD',
                    'Access-Control-Allow-Headers' => '*',
                ];
                if ($status === 206) {
                    $headers['Content-Range'] = 'bytes ' . $start . '-' . $end . '/' . $size;
                }
                return $headers;
            })());
        }

        return response()->stream(function () use ($stream, $length) {
            $buffer = 1024 * 1024;
            $bytesLeft = $length;
            while ($bytesLeft > 0 && !feof($stream)) {
                $read = ($bytesLeft > $buffer) ? $buffer : $bytesLeft;
                echo fread($stream, $read);
                $bytesLeft -= $read;
                @ob_flush();
                flush();
            }
            fclose($stream);
        }, $status, (function() use ($mime, $length, $status, $start, $end, $size) {
            $headers = [
                'Content-Type' => $mime,
                'Accept-Ranges' => 'bytes',
                'Content-Length' => (string) $length,
                'Cache-Control' => 'public, max-age=0',
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS, HEAD',
                'Access-Control-Allow-Headers' => '*',
            ];
            if ($status === 206) {
                $headers['Content-Range'] = 'bytes ' . $start . '-' . $end . '/' . $size;
            }
            return $headers;
        })());
    }

    /**
     * Display media player page for a device (like Flutter app)
     * Route: GET /display/{mac?}
     */
    public function displayPlayer(?string $mac = null)
    {
        $deviceName = 'Media Player';
        $client = null;
        $availablePendrives = [];
        $activeLayout = null;
        
        if ($mac) {
            try {
                $device = ClientMacAddress::where('mac_address', $mac)->first();
                if ($device) {
                    // Mark heartbeat (online signal)
                    $device->touch();
                    $deviceName = $device->device_name ?? 'Media Player';
                    $client = $device->client;

                    // Get available pendrives for this client
                    if ($client && $client->pendrive_enabled && $client->pendrive_path) {
                        $availablePendrives = $this->getAvailablePendrives($client);
                    }

                    // Get active layout for this client (if any)
                    if ($client) {
                        try {
                            $activeLayout = Layout::where('client_id', $client->id)
                                ->where('is_active', true)
                                ->orderByDesc('id')
                                ->first();
                        } catch (\Exception $e) {
                            $activeLayout = null;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Continue with null mac
            }
        }
        
        return view('client.media.display', [
            'mac' => $mac,
            'deviceName' => $deviceName,
            'client' => $client,
            'availablePendrives' => $availablePendrives,
            'layout' => $activeLayout,
        ]);
    }
    
    /**
     * Get available pendrives for a client
     */
    private function getAvailablePendrives($client)
    {
        $pendrives = [];
        
        if (!$client->pendrive_enabled || !$client->pendrive_path) {
            return $pendrives;
        }
        
        try {
            // Check if the pendrive path exists and is accessible
            if (is_dir($client->pendrive_path) && is_readable($client->pendrive_path)) {
                $pendrives[] = [
                    'id' => 'main_pendrive',
                    'name' => 'Main Pendrive',
                    'path' => $client->pendrive_path,
                    'enabled' => true,
                    'last_scan' => $client->pendrive_last_scan ? 
                        \Carbon\Carbon::parse($client->pendrive_last_scan)->format('Y-m-d H:i:s') : null
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error checking pendrive access: ' . $e->getMessage());
        }
        
        return $pendrives;
    }
} 