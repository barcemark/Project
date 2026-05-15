<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'property_interest',
        'preferred_schedule',
        'message',
        'admin_reply',
        'status',
        'read_at',
        'replied_at',
    ];

    protected $casts = [
        'preferred_schedule' => 'date',
        'read_at' => 'datetime',
        'replied_at' => 'datetime',
    ];
}
