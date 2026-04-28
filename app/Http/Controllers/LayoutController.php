<?php

namespace App\Http\Controllers;

use App\Models\Layout;
use Illuminate\Http\Request;

class LayoutController extends Controller
{
    /**
     * Display a listing of the layouts.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $layouts = Layout::latest()->paginate(10);
        return view('layouts.index', compact('layouts'));
    }

    /**
     * Show the form for creating a new layout.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('layouts.create');
    }

    /**
     * Store a newly created layout in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'is_active' => 'boolean'
        ]);

        Layout::create($validated);

        return redirect()->route('layouts.index')
            ->with('success', 'Layout created successfully.');
    }

    /**
     * Display the specified layout.
     *
     * @param  \App\Models\Layout  $layout
     * @return \Illuminate\Http\Response
     */
    public function show(Layout $layout)
    {
        return view('layouts.show', compact('layout'));
    }

    /**
     * Show the form for editing the specified layout.
     *
     * @param  \App\Models\Layout  $layout
     * @return \Illuminate\Http\Response
     */
    public function edit(Layout $layout)
    {
        return view('layouts.edit', compact('layout'));
    }

    /**
     * Update the specified layout in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Layout  $layout
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Layout $layout)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'is_active' => 'boolean'
        ]);

        $layout->update($validated);

        return redirect()->route('layouts.index')
            ->with('success', 'Layout updated successfully.');
    }

    /**
     * Remove the specified layout from storage.
     *
     * @param  \App\Models\Layout  $layout
     * @return \Illuminate\Http\Response
     */
    public function destroy(Layout $layout)
    {
        $layout->delete();

        return redirect()->route('layouts.index')
            ->with('success', 'Layout deleted successfully.');
    }
} 