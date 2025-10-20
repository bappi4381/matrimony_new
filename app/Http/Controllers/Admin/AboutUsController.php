<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function index()
    {
        // প্রথম record দেখানো
        $about = AboutUs::first();
        return view('admin.about_us.index', compact('about'));
    }

    public function createOrEdit()
    {
        $about = AboutUs::first();
        return view('admin.about_us.form', compact('about'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'mission' => 'nullable|string|max:255',
            'vision' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $about = AboutUs::first();
        $data = $request->all();

        if ($request->hasFile('image')) {
            // আগের image delete
            if ($about && $about->image) {
                Storage::disk('public')->delete($about->image);
            }
            $data['image'] = $request->file('image')->store('about_us', 'public');
        }

        if ($about) {
            $about->update($data);
            $message = "About Us updated successfully.";
        } else {
            AboutUs::create($data);
            $message = "About Us created successfully.";
        }

        return redirect()->route('admin.about-us.index')->with('success', $message);
    }
}
