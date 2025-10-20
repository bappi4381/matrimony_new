<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Package;
use App\Models\Purchase;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::with(['profile', 'purchases.package'])->paginate(10); 
        return view('admin.users.index', compact('users'));
    }

    // Show specific user
    public function show(User $user)
    {
        $user->load(['profile', 'purchases.package']);
        return view('admin.users.show', compact('user'));
    }

    // Active users (profile completed + purchased package)
    public function active() {
        $activeUsers = User::with(['profile', 'purchases.package'])
                   ->whereHas('profile', function($q){
                       $q->where('is_active', 1)
                         ->where('last_login_at', '>=', now()->subDays(30));
                   })
                   ->paginate(10);

        return view('admin.users.active', compact('activeUsers'));
    }

    // Admin Add Biodata Form
    public function createBiodata(User $user)
    {
        return view('admin.users.biodata_create', compact('user'));
    }

    // Store Biodata
    public function storeBiodata(Request $request, User $user)
    {
        $request->validate([
            'bio' => 'nullable|string',
            'gender' => 'required|in:Male,Female,Other',
            'phone_number' => 'nullable|string|max:20',
            'height' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'complexion' => 'nullable|string|max:50',
            'marital_status' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'emergency_contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'birthdate' => 'nullable|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'education' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'interests' => 'nullable|string|max:500',
        ]);

        $data = $request->all();

        if($request->hasFile('profile_picture')){
            $file = $request->file('profile_picture');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/profile_pictures'), $filename);
            $data['profile_picture'] = $filename;
        }

        $user->profile()->create($data);

        return redirect()->route('admin.users.show', $user->id)
                        ->with('success', 'Biodata added successfully.');
    }
}
