<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_name',
        'customer_phone',
        'photographer_id',
        'event_date',
        'status',
        'price',
        'notes'
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
