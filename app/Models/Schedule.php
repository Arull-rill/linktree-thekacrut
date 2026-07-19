<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_name',
        'event_date',
        'location',
        'city',
        'ticket_url',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('is_active', true)
            ->where('event_date', '>=', now()->startOfDay())
            ->orderBy('event_date');
    }
}
