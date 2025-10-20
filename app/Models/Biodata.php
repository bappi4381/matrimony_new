<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'biodata_number',
        'full_name',
        'gender',
        'date_of_birth',
        'religion',
        'community',
        'marital_status',
        'height',
        'weight',
        'complexion',
        'education',
        'occupation',
        'about',
        'father_name',
        'mother_name',
        'family_status',
        'address',
        'phone',
        'email',
        'photo',
        'is_active',
    ];

    // Cast fields to proper data types
    protected $casts = [
        'date_of_birth' => 'date',
        'education' => 'array',
        'occupation' => 'array',
        'address' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Accessor for full address (combines present and permanent)
     */
    public function getFullAddressAttribute()
    {
        if (!$this->address) return null;

        $present = $this->address['present'] ?? '';
        $permanent = $this->address['permanent'] ?? '';

        return "Present: $present | Permanent: $permanent";
    }

    /**
     * Mutator to ensure phone is stored as a string
     */
    public function setPhoneAttribute($value)
    {
        // Remove spaces, dashes, etc.
        $this->attributes['phone'] = preg_replace('/\D/', '', $value);
    }

    /**
     * Scope for active biodatas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
