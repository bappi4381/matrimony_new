<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Biodata;
use App\Models\SuccessStory;

class HomeController extends Controller
{
    public function slider()
    {
        $sliders = Slider::where('is_active', 1)->get();
        return response()->json([
            'sliders' => $sliders,
        ]);
    }
    public function featured()
    {
        $biodatas = Biodata::where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get(['id', 'biodata_number', 'full_name', 'marital_status', 'address', 'occupation', 'date_of_birth', 'photo']);

        return response()->json([
            'status' => true,
            'data' => $biodatas
        ]);
    }
    public function stats()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'total_biodata' => Biodata::count(),
                'total_male' => Biodata::where('gender', 'Male')->count(),
                'total_female' => Biodata::where('gender', 'Female')->count(),
                'total_married' => SuccessStory::count(),
            ]
        ]);
    }



    
}
