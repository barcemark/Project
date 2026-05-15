<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionNotification extends Model
{
    protected $fillable = [
        'reference',
        'client_name',
        'amount',
        'bill_type',
        'status',
        'note',
        'read_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'read_at' => 'datetime',
    ];
}
