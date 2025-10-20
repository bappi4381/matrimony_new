<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $biodatas = Biodata::latest()->paginate(10);
        return view('admin.biodatas.index', compact('biodatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $biodata = new Biodata();
        return view('admin.biodatas.create', compact('biodata'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|string',
            'date_of_birth' => 'required|date',
            'religion' => 'nullable|string|max:100',
            'community' => 'nullable|string|max:100',
            'marital_status' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:10',
            'weight' => 'nullable|string|max:10',
            'complexion' => 'nullable|string|max:50',
            'education' => 'nullable|array',
            'occupation' => 'nullable|array',
            'about' => 'nullable|string',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'family_status' => 'nullable|string|max:255',
            'address.present' => 'nullable|string|max:255',
            'address.permanent' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        // Auto-generate biodata_number
        $data['biodata_number'] = $this->generateBiodataNumber();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('biodata_photos', 'public');
        }

        // Checkbox for is_active
        $data['is_active'] = $request->has('is_active');

        Biodata::create($data);

        return redirect()->route('admin.biodatas.index')->with('success', 'Biodata created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Biodata $biodata)
    {
        return view('admin.biodatas.show', compact('biodata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Biodata $biodata)
    {
        return view('admin.biodatas.edit', compact('biodata'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Biodata $biodata)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|string',
            'date_of_birth' => 'required|date',
            'religion' => 'nullable|string|max:100',
            'community' => 'nullable|string|max:100',
            'marital_status' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:10',
            'weight' => 'nullable|string|max:10',
            'complexion' => 'nullable|string|max:50',
            'education' => 'nullable|array',
            'occupation' => 'nullable|array',
            'about' => 'nullable|string',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'family_status' => 'nullable|string|max:255',
            'address.present' => 'nullable|string|max:255',
            'address.permanent' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($biodata->photo) {
                Storage::disk('public')->delete($biodata->photo);
            }
            $data['photo'] = $request->file('photo')->store('biodata_photos', 'public');
        }

        // Checkbox for is_active
        $data['is_active'] = $request->has('is_active');

        $biodata->update($data);

        return redirect()->route('admin.biodatas.index')->with('success', 'Biodata updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Biodata $biodata)
    {
        if ($biodata->photo) {
            Storage::disk('public')->delete($biodata->photo);
        }

        $biodata->delete();

        return redirect()->route('admin.biodatas.index')->with('success', 'Biodata deleted successfully!');
    }

    /**
     * Generate auto-increment biodata number.
     */
    protected function generateBiodataNumber()
    {
        $last = Biodata::latest('id')->first();
        $number = $last ? $last->id + 1 : 1;
        return 'BD-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
