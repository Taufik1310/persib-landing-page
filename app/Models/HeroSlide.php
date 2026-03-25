<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'description',
        'date',
        'image',
        'link',
        'order',
        'is_active'
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Scope untuk slide aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
