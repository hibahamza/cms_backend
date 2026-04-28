<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\DataFeed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDataFeedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $dataFeeds = DataFeed::where('client_id', $client->id)
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);
        
        return view('client.data-feeds.index', compact('dataFeeds'));
    }

    public function create()
    {
        return view('client.data-feeds.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'feed_url' => 'required|url|max:500',
            'feed_type' => 'required|in:rss,json,xml,api',
            'update_frequency' => 'required|in:realtime,hourly,daily,weekly',
            'is_active' => 'boolean',
            'cache_duration' => 'nullable|integer|min:1|max:1440'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['is_active'] = $request->has('is_active');
        $validated['cache_duration'] = $validated['cache_duration'] ?? 60; // Default 60 minutes
        
        DataFeed::create($validated);
        
        return redirect()->route('client.data-feeds.index')
            ->with('success', 'Data feed created successfully.');
    }

    public function show(DataFeed $dataFeed)
    {
        $client = Auth::guard('client')->user();
        
        if ($dataFeed->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.data-feeds.show', compact('dataFeed'));
    }

    public function edit(DataFeed $dataFeed)
    {
        $client = Auth::guard('client')->user();
        
        if ($dataFeed->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.data-feeds.edit', compact('dataFeed'));
    }

    public function update(Request $request, DataFeed $dataFeed)
    {
        $client = Auth::guard('client')->user();
        
        if ($dataFeed->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'feed_url' => 'required|url|max:500',
            'feed_type' => 'required|in:rss,json,xml,api',
            'update_frequency' => 'required|in:realtime,hourly,daily,weekly',
            'is_active' => 'boolean',
            'cache_duration' => 'nullable|integer|min:1|max:1440'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        $validated['cache_duration'] = $validated['cache_duration'] ?? 60;
        
        $dataFeed->update($validated);
        
        return redirect()->route('client.data-feeds.index')
            ->with('success', 'Data feed updated successfully.');
    }

    public function destroy(DataFeed $dataFeed)
    {
        $client = Auth::guard('client')->user();
        
        if ($dataFeed->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $dataFeed->delete();
        
        return redirect()->route('client.data-feeds.index')
            ->with('success', 'Data feed deleted successfully.');
    }
}

