<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentCreationController extends Controller
{
    /**
     * Display a listing of the content items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $contents = Content::latest()->paginate(10);
        return view('content-creation.index', compact('contents'));
    }

    /**
     * Show the form for creating a new content item.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('content-creation.create');
    }

    /**
     * Store a newly created content item in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|string|in:text,image,video,audio',
            'content' => 'required|string',
            'is_active' => 'boolean'
        ]);

        Content::create($validated);

        return redirect()->route('content-creation.index')
            ->with('success', 'Content created successfully.');
    }

    /**
     * Display the specified content item.
     *
     * @param  \App\Models\Content  $content
     * @return \Illuminate\Http\Response
     */
    public function show(Content $content)
    {
        return view('content-creation.show', compact('content'));
    }

    /**
     * Show the form for editing the specified content item.
     *
     * @param  \App\Models\Content  $content
     * @return \Illuminate\Http\Response
     */
    public function edit(Content $content)
    {
        return view('content-creation.edit', compact('content'));
    }

    /**
     * Update the specified content item in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Content  $content
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Content $content)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|string|in:text,image,video,audio',
            'content' => 'required|string',
            'is_active' => 'boolean'
        ]);

        $content->update($validated);

        return redirect()->route('content-creation.index')
            ->with('success', 'Content updated successfully.');
    }

    /**
     * Remove the specified content item from storage.
     *
     * @param  \App\Models\Content  $content
     * @return \Illuminate\Http\Response
     */
    public function destroy(Content $content)
    {
        $content->delete();

        return redirect()->route('content-creation.index')
            ->with('success', 'Content deleted successfully.');
    }
} 