<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    Use HasFactory;
    protected $fillable = [
        'user_id',
        'bio',
        'gender',
        'phone_number',
        'height',
        'weight',
        'complexion',
        'marital_status',
        'religion',
        'father_name',
        'mother_name',
        'emergency_contact_number',
        'address',
        'birthdate',
        'profile_picture',
        'education',
        'occupation',
        'interests',
        'is_active',
        'last_login_at',
    ];
    public function user() {
        return $this->belongsTo(User::class);
    }
}
