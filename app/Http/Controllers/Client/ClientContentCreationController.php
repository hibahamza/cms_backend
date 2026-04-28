<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientContentCreationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $contents = Content::where('client_id', $client->id)
                         ->orderBy('created_at', 'desc')
                         ->paginate(15);
        
        return view('client.content-creation.index', compact('contents'));
    }

    public function create()
    {
        return view('client.content-creation.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:text,image,video,html,json',
            'content_data' => 'required|string',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
            'is_published' => 'boolean',
            'scheduled_at' => 'nullable|date|after:now'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['is_published'] = $request->has('is_published');
        
        if ($validated['tags']) {
            $validated['tags'] = json_encode(explode(',', $validated['tags']));
        }
        
        Content::create($validated);
        
        return redirect()->route('client.content-creation.index')
            ->with('success', 'Content created successfully.');
    }

    public function show(Content $content)
    {
        $client = Auth::guard('client')->user();
        
        if ($content->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.content-creation.show', compact('content'));
    }

    public function edit(Content $content)
    {
        $client = Auth::guard('client')->user();
        
        if ($content->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.content-creation.edit', compact('content'));
    }

    public function update(Request $request, Content $content)
    {
        $client = Auth::guard('client')->user();
        
        if ($content->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:text,image,video,html,json',
            'content_data' => 'required|string',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
            'is_published' => 'boolean',
            'scheduled_at' => 'nullable|date'
        ]);
        
        $validated['is_published'] = $request->has('is_published');
        
        if ($validated['tags']) {
            $validated['tags'] = json_encode(explode(',', $validated['tags']));
        }
        
        $content->update($validated);
        
        return redirect()->route('client.content-creation.index')
            ->with('success', 'Content updated successfully.');
    }

    public function destroy(Content $content)
    {
        $client = Auth::guard('client')->user();
        
        if ($content->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $content->delete();
        
        return redirect()->route('client.content-creation.index')
            ->with('success', 'Content deleted successfully.');
    }
}

