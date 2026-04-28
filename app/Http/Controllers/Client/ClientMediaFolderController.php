<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MediaFolder;
use App\Models\Client;
use App\Models\Player;
use App\Models\PlaylistGroup;
use App\Models\Playlist;
use App\Models\ClientMacAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ClientMediaFolderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Get the current client
        $client = Auth::guard('client')->user();
        
        // Apply filters based on request parameters
        $query = MediaFolder::query();
        
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        } else {
            // By default, only return top-level folders (no parent)
            $query->whereNull('parent_id');
        }
        
        // Always filter by current client
        $query->where('client_id', $client->id);
        
        if ($request->has('player_id')) {
            $query->where('player_id', $request->input('player_id'));
        }
        
        if ($request->has('type')) {
            $query->where('type', $request->input('type'));
        }
        
        $folders = $query->get();
        
        // Return in the format expected by the view
        return response()->json(['folders' => $folders]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Get the current client
        $client = Auth::guard('client')->user();
        
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string',
            'player_id' => 'nullable|exists:players,id',
            'parent_id' => 'nullable|exists:media_folders,id',
        ]);
        
        // Always set client_id to current client
        $validated['client_id'] = $client->id;
        
        // Generate path
        $path = $this->generatePath($validated);
        $validated['path'] = $path;
        
        // Create the folder
        $folder = MediaFolder::create($validated);
        // Also create a matching playlist for this client
        try {
            $pg = PlaylistGroup::firstOrCreate([
                'client_id' => $client->id,
                'name' => $validated['name'],
            ], [
                'description' => null,
            ]);
            Playlist::create([
                'client_id' => $client->id,
                'name' => $validated['name'],
                'description' => null,
                'playlist_group_id' => $pg->id,
                'display_duration' => 0,
                'auto_play' => false,
                'loop_playlist' => true,
                'transition_duration' => 0,
                'is_active' => true,
            ]);
        } catch (\Throwable $e) {
            // Non-fatal if playlist creation fails; folder creation still succeeds
        }

        return response()->json($folder, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $client = Auth::guard('client')->user();
        $folder = MediaFolder::where('id', $id)
                             ->where('client_id', $client->id)
                             ->firstOrFail();
        
        return response()->json($folder);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $client = Auth::guard('client')->user();
        $folder = MediaFolder::where('id', $id)
                             ->where('client_id', $client->id)
                             ->firstOrFail();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $folder->update($validated);
        
        return response()->json($folder);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client = Auth::guard('client')->user();
        $folder = MediaFolder::where('id', $id)
                             ->where('client_id', $client->id)
                             ->firstOrFail();
        
        // Best-effort cleanup: unassign devices from matching playlist group and delete associated playlists/groups
        try {
            $pg = PlaylistGroup::where('client_id', $client->id)
                ->where('name', $folder->name)
                ->first();
            if ($pg) {
                // Unassign any devices referencing this playlist group
                ClientMacAddress::where('client_id', $client->id)
                    ->where('playlist_group_id', $pg->id)
                    ->update(['playlist_group_id' => null]);
                // Delete playlists in this group
                Playlist::where('playlist_group_id', $pg->id)->delete();
                // Delete the group itself
                $pg->delete();
            }
        } catch (\Throwable $e) {
            // Ignore cleanup failures to not block folder deletion
        }

        $folder->delete();
        
        return response()->json(null, 204);
    }
    
    /**
     * Get folders for a specific client
     */
    public function getClientFolders(Request $request, $clientId)
    {
        // Only allow access to current client's folders
        $client = Auth::guard('client')->user();
        
        if ($client->id != $clientId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $query = MediaFolder::where('client_id', $clientId)
                            ->whereNull('player_id');
                            
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        } else {
            $query->whereNull('parent_id');
        }
        
        $folders = $query->get();
        
        return response()->json($folders);
    }
    
    /**
     * Get folders for a specific player
     */
    public function getPlayerFolders(Request $request, $playerId)
    {
        // Get the current client
        $client = Auth::guard('client')->user();
        
        $query = MediaFolder::where('client_id', $client->id)
                           ->where('player_id', $playerId);
                           
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        } else {
            $query->whereNull('parent_id');
        }
        
        $folders = $query->get();
        
        return response()->json(['folders' => $folders]);
    }
    
    /**
     * Generate folder path
     */
    private function generatePath($data)
    {
        $path = '';
        
        // If parent folder exists, use its path as prefix
        if (!empty($data['parent_id'])) {
            $parentFolder = MediaFolder::find($data['parent_id']);
            if ($parentFolder) {
                $path = $parentFolder->path . '/';
            }
        }
        
        // Add folder name to path
        $path .= Str::slug($data['name']) . '_' . time();
        
        return $path;
    }
} 