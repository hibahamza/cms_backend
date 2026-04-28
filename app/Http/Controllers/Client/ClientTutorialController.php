<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Tutorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientTutorialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $tutorials = Tutorial::where('client_id', $client->id)
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);
        
        return view('client.tutorials.index', compact('tutorials'));
    }

    public function create()
    {
        return view('client.tutorials.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['status'] = 'published';
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('tutorials', $imageName, 'public');
            $validated['image_path'] = $imagePath;
        }
        
        Tutorial::create($validated);
        
        return redirect()->route('client.tutorials.index')
            ->with('success', 'Tutorial created successfully.');
    }

    public function show(Tutorial $tutorial)
    {
        $client = Auth::guard('client')->user();
        
        if ($tutorial->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.tutorials.show', compact('tutorial'));
    }

    public function edit(Tutorial $tutorial)
    {
        $client = Auth::guard('client')->user();
        
        if ($tutorial->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.tutorials.edit', compact('tutorial'));
    }

    public function update(Request $request, Tutorial $tutorial)
    {
        $client = Auth::guard('client')->user();
        
        if ($tutorial->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($tutorial->image_path) {
                Storage::disk('public')->delete($tutorial->image_path);
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('tutorials', $imageName, 'public');
            $validated['image_path'] = $imagePath;
        }
        
        $tutorial->update($validated);
        
        return redirect()->route('client.tutorials.index')
            ->with('success', 'Tutorial updated successfully.');
    }

    public function destroy(Tutorial $tutorial)
    {
        $client = Auth::guard('client')->user();
        
        if ($tutorial->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Delete image if exists
        if ($tutorial->image_path) {
            Storage::disk('public')->delete($tutorial->image_path);
        }
        
        $tutorial->delete();
        
        return redirect()->route('client.tutorials.index')
            ->with('success', 'Tutorial deleted successfully.');
    }
}

