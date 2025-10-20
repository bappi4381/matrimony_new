<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(10);
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slider_img' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'slider_content' => 'nullable|string',
        ]);

        $path = $request->file('slider_img')->store('sliders', 'public');

        Slider::create([
            'slider_img' => $path,
            'slider_content' => $request->slider_content,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'slider_img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'slider_content' => 'nullable|string',
        ]);

        if ($request->hasFile('slider_img')) {
            if ($slider->slider_img && Storage::disk('public')->exists($slider->slider_img)) {
                Storage::disk('public')->delete($slider->slider_img);
            }
            $path = $request->file('slider_img')->store('sliders', 'public');
            $slider->slider_img = $path;
        }

        $slider->slider_content = $request->slider_content;
        $slider->is_active = $request->has('is_active');
        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->slider_img && Storage::disk('public')->exists($slider->slider_img)) {
            Storage::disk('public')->delete($slider->slider_img);
        }
        $slider->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }    
}
