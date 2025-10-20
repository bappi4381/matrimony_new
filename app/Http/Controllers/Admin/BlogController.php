<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Blog;


class BlogController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $blogs = Blog::latest()->paginate(5);
        return view('admin.blogs.index', compact('blogs'));
    }
    // Show the form for creating a new resource.
    public function create()
    {
        return view('admin.blogs.create');
    }
    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5048',
            'published_at' => 'required|date',
            'is_published' => 'required|boolean',
        ]); 

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blogs', 'public');
        }

        Blog::create([
            'title' => $request->title,
            'content' => $request->content,
            'published_at' => $request->published_at,
            'image' => $path,
            'is_published' => $request->is_published,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }   
    // Show the form for editing the specified resource.
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }
    // Update the specified resource in storage.
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'published_at' => 'required|date',
            'is_published' => 'sometimes|boolean',
        ]);
        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $path = $request->file('image')->store('blogs', 'public');
            $blog->image = $path;
        }
        $blog->title = $request->title;
        $blog->published_at = $request->published_at;
        $blog->content = $request->content;
        $blog->is_published = $request->is_published ?? 0;
        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }
    // Remove the specified resource from storage.
    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
    }   
}
