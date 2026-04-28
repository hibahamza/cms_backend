<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Layout;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientLayoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();

        $query = Layout::where('client_id', $client->id);

        if ($name = request('name')) {
            $query->where('name', 'like', '%' . $name . '%');
        }

        if ($resolution = request('resolution')) {
            $query->where(function ($q) use ($resolution) {
                $q->where('width', '=', (int) explode('x', $resolution)[0])
                  ->where('height', '=', (int) explode('x', $resolution)[1]);
            });
        }

        $layouts = $query->orderBy('name')->paginate(15);

        return view('client.layouts.index', compact('layouts'));
    }

    public function create()
    {
        $client = Auth::guard('client')->user();
        $locations = Location::where('client_id', $client->id)->orderBy('name')->get();

        return view('client.layouts.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'location_id' => 'nullable|exists:locations,id',
            'width' => 'required|integer|min:1',
            'height' => 'required|integer|min:1',
            'background_color' => 'nullable|string|max:7',
            'template_data' => 'required|json',
            'is_active' => 'boolean'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['is_active'] = $request->has('is_active');
        // Ensure non-null content for DB column
        
        if (!array_key_exists('content', $validated) || $validated['content'] === null) {
            $validated['content'] = '';
        }

        // Merge location into template_data (server-side) to be safe
        $template = json_decode($validated['template_data'] ?? '{}', true) ?: [];
       
        if (!empty($validated['location_id'])) {
           
            $location = Location::find($validated['location_id']);
            
            if ($location) {
                $template['location_id'] = $location->id;
                $template['location_name'] = $location->name;
            }
        }
        $validated['template_data'] = json_encode($template);
        
        Layout::create($validated);
        
        return redirect()->route('client.layouts.index')
            ->with('success', 'Layout created successfully.');
    }

    public function show(Layout $layout)
    {
        $client = Auth::guard('client')->user();
        
        if ($layout->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.layouts.show', compact('layout'));
    }

    public function edit(Layout $layout)
    {
        $client = Auth::guard('client')->user();
        
        if ($layout->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }

        $locations = Location::where('client_id', $client->id)->orderBy('name')->get();

        return view('client.layouts.edit', compact('layout', 'locations'));
    }

    public function update(Request $request, Layout $layout)
    {
        $client = Auth::guard('client')->user();
        
        if ($layout->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'location_id' => 'nullable|exists:locations,id',
            'width' => 'required|integer|min:1',
            'height' => 'required|integer|min:1',
            'background_color' => 'nullable|string|max:7',
            'template_data' => 'required|json',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        // Preserve existing non-null content if not provided
        if (!array_key_exists('content', $validated) || $validated['content'] === null) {
            $validated['content'] = $layout->content ?? '';
        }

        // Merge updated location into template_data
        $template = json_decode($validated['template_data'] ?? '{}', true) ?: [];
        if (!empty($validated['location_id'])) {
            $location = Location::find($validated['location_id']);
            if ($location) {
                $template['location_id'] = $location->id;
                $template['location_name'] = $location->name;
            }
        } else {
            // If cleared, remove location info
            unset($template['location_id'], $template['location_name']);
        }
        $validated['template_data'] = json_encode($template);
        
        $layout->update($validated);
        
        return redirect()->route('client.layouts.index')
            ->with('success', 'Layout updated successfully.');
    }

    public function destroy(Layout $layout)
    {
        $client = Auth::guard('client')->user();
        
        if ($layout->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $layout->delete();
        
        return redirect()->route('client.layouts.index')
            ->with('success', 'Layout deleted successfully.');
    }
}

