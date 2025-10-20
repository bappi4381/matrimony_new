<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class blog extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'content', 'image', 'is_published', 'published_at'];

    // Automatically generate slug on creating/updating
    protected static function booted()
    {
        static::saving(function ($blog) {
            $blog->slug = Str::slug($blog->title);
        });
    }
    protected $casts = [
        'published_at' => 'datetime',
    ];
}
