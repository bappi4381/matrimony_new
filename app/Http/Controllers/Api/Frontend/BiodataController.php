<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Biodata;

class BiodataController extends Controller
{ 
    public function index(Request $request)
    {
        $query = Biodata::query();

        // Filters
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('marital_status')) {
            $query->where('marital_status', $request->marital_status);
        }

        if ($request->filled('education')) {
            $query->whereJsonContains('education', $request->education);
        }

        if ($request->filled('district')) {
            $query->where('address->permanent', 'LIKE', '%' . $request->district . '%');
        }

        // Only active biodatas
        $query->where('is_active', true);

        $biodatas = $query->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $biodatas
        ]);
    }
    public function show($id)
    {
        $biodata = Biodata::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $biodata
        ]);
    }
    
}
