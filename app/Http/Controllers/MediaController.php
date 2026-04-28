<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Client;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        $rootMedia = Media::whereNull('client_id')->whereNull('player_id')->get();
        
        return view('media.index', compact('clients', 'rootMedia'));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'file' => 'required|file', // Remove size limit
                'is_4k' => 'nullable', // Make is_4k nullable instead of boolean
                'client_id' => 'nullable|exists:clients,id',
                'player_id' => 'nullable|exists:players,id'
            ]);
    
            $file = $request->file('file');
            
            // Determine storage path based on client/player
            $path = 'media';
            $folderPath = null;
            
            if (isset($validated['client_id'])) {
                $client = Client::find($validated['client_id']);
                $path .= '/' . Str::slug($client->name);
                $folderPath = $path;
                
                if (isset($validated['player_id'])) {
                    $player = Player::find($validated['player_id']);
                    $path .= '/' . Str::slug($player->name);
                    $folderPath = $path;
                }
            }
            
            // Create directory if it doesn't exist
            $fullPath = storage_path('app/public/' . $path);
            if (!File::isDirectory($fullPath)) {
                if (!File::makeDirectory($fullPath, 0755, true)) {
                    throw new \Exception("Could not create directory: {$fullPath}");
                }
            }
            
            $storagePath = $file->store($path, 'public');
            
            if (!$storagePath) {
                throw new \Exception("Failed to store file");
            }
            
            // Get file metadata
            $fileSize = $file->getSize();
            $fileType = $file->getMimeType();
            $duration = null;
            $resolution = '1920x1080'; // Default resolution
            
            // Get media metadata for video files
            if (Str::startsWith($fileType, 'video/')) {
                // For video files, we could use getID3 to get resolution and duration
                // This would require installing getid3 package
                // For now, we'll just use default values
                $duration = 0;
            }
            
            // Fix is_4k handling - convert various forms to boolean
            $is4k = false;
            if (isset($validated['is_4k'])) {
                if ($validated['is_4k'] === 'true' || $validated['is_4k'] === '1' || $validated['is_4k'] === 1 || $validated['is_4k'] === true) {
                    $is4k = true;
                }
            }
            
            // Create media record
            $media = Media::create([
                'title' => $validated['title'],
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $storagePath,
                'file_type' => $fileType,
                'file_size' => $fileSize,
                'resolution' => $resolution,
                'duration' => $duration,
                'is_4k' => $is4k,
                'client_id' => $validated['client_id'] ?? null,
                'player_id' => $validated['player_id'] ?? null,
                'folder_path' => $folderPath
            ]);
    
            if ($request->ajax()) {
                return response()->json(['success' => true, 'media' => $media]);
            }
    
            return redirect()->route('media.index')
                ->with('success', 'Media uploaded successfully.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            
            return redirect()->back()->with('error', 'Error uploading media: ' . $e->getMessage());
        }
    }

    public function show(Media $media)
    {
        return view('media.show', compact('media'));
    }

    public function edit(Media $media)
    {
        return view('media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_4k' => 'boolean'
        ]);

        $media->update($validated);

        return redirect()->route('media.index')
            ->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->file_path);
        $media->delete();

        return redirect()->route('media.index')
            ->with('success', 'Media deleted successfully.');
    }

    public function upload(Request $request)
    {
        return $this->store($request);
    }
    
    /**
     * Get client folders
     */
    public function getClientFolders(Request $request)
    {
        $clients = Client::all()->map(function($client) {
            $mediaCount = Media::where('client_id', $client->id)->whereNull('player_id')->count();
            
            return [
                'id' => $client->id,
                'name' => $client->name,
                'media_count' => $mediaCount,
                'players' => $client->players
            ];
        });
        
        return response()->json($clients);
    }
    
    /**
     * Get client media
     */
    public function getClientMedia(Request $request, $clientId)
    {
        $query = Media::where('client_id', $clientId)
            ->whereNull('player_id');
            
        // Filter by folder if specified
        if ($request->has('folder_id')) {
            $folderId = $request->input('folder_id');
            
            // Get the folder path from the MediaFolder model
            $folder = \App\Models\MediaFolder::find($folderId);
            if ($folder) {
                $query->where('folder_path', $folder->path);
            }
        }
        
        $media = $query->get();
            
        return response()->json($media);
    }
    
    /**
     * Get player media
     */
    public function getPlayerMedia(Request $request, $clientId, $playerId)
    {
        $query = Media::where('client_id', $clientId)
            ->where('player_id', $playerId);
            
        // Filter by folder if specified
        if ($request->has('folder_id')) {
            $folderId = $request->input('folder_id');
            
            // Get the folder path from the MediaFolder model
            $folder = \App\Models\MediaFolder::find($folderId);
            if ($folder) {
                $query->where('folder_path', $folder->path);
            }
        }
        
        $media = $query->get();
            
        return response()->json($media);
    }
}
