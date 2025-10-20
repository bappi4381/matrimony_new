<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoBlog;
use Illuminate\Http\Request;

class VedioBlogController extends Controller
{
    public function index()
    {
        $videoblogs = VideoBlog::latest()->paginate(5);
        return view('admin.videoblogs.index', compact('videoblogs'));
    }

    public function create()
    {
        return view('admin.videoblogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_link' => 'required|url',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        VideoBlog::create($request->all());

        return redirect()->route('admin.videoblogs.index')->with('success', 'Video Blog created successfully.');
    }

    public function edit(VideoBlog $videoblog)
    {
        return view('admin.videoblogs.edit', compact('videoblog'));
    }

    public function update(Request $request, VideoBlog $videoblog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_link' => 'required|url',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $videoblog->update($request->all());

        return redirect()->route('admin.videoblogs.index')->with('success', 'Video Blog updated successfully.');
    }

    public function destroy(VideoBlog $videoblog)
    {
        $videoblog->delete();
        return redirect()->route('admin.videoblogs.index')->with('success', 'Video Blog deleted successfully.');
    }
}
