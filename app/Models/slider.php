<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class slider extends Model
{   
    use HasFactory;

    protected $fillable = [
        'slider_img',
        'slider_content',
        'is_active',
    ];
}
