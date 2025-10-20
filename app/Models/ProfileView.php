<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileView extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'user_id', 'user_profile_id'
    ];
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function userProfile() {
        return $this->belongsTo(UserProfile::class);
    }
}
