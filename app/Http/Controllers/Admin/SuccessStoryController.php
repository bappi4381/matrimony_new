<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuccessStoryController extends Controller
{
    public function index()
    {
        $stories = SuccessStory::latest()->paginate(10);
        return view('admin.success_stories.index', compact('stories'));
    }

    public function create()
    {
        return view('admin.success_stories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('success_stories', 'public');
        }

        SuccessStory::create($data);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story created successfully.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('admin.success_stories.edit', compact('successStory'));
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'author_name' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($successStory->image) {
                Storage::disk('public')->delete($successStory->image);
            }
            $data['image'] = $request->file('image')->store('success_stories', 'public');
        }

        $successStory->update($data);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story updated successfully.');
    }

    public function destroy(SuccessStory $successStory)
    {
        if ($successStory->image) {
            Storage::disk('public')->delete($successStory->image);
        }
        $successStory->delete();
        return redirect()->route('admin.success-stories.index')->with('success', 'Success story deleted successfully.');
    }
}

