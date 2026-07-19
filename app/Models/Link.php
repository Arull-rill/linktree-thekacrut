<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'url',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Cuma link yang aktif, urut sesuai kolom 'order'
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
