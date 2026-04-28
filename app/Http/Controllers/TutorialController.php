<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial::latest()->paginate(10);
        return view('tutorials.index', compact('tutorials'));
    }

    public function create()
    {
        return view('tutorials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $tutorial = new Tutorial($validated);
        
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('tutorials/thumbnails', 'public');
            $tutorial->thumbnail = $path;
        }

        $tutorial->save();

        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial created successfully.');
    }

    public function show(Tutorial $tutorial)
    {
        return view('tutorials.show', compact('tutorial'));
    }

    public function edit(Tutorial $tutorial)
    {
        return view('tutorials.edit', compact('tutorial'));
    }

    public function update(Request $request, Tutorial $tutorial)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($tutorial->thumbnail) {
                \Storage::disk('public')->delete($tutorial->thumbnail);
            }
            $path = $request->file('thumbnail')->store('tutorials/thumbnails', 'public');
            $validated['thumbnail'] = $path;
        }

        $tutorial->update($validated);

        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial updated successfully.');
    }

    public function destroy(Tutorial $tutorial)
    {
        if ($tutorial->thumbnail) {
            \Storage::disk('public')->delete($tutorial->thumbnail);
        }
        
        $tutorial->delete();
        
        return redirect()->route('tutorials.index')
            ->with('success', 'Tutorial deleted successfully.');
    }
} 