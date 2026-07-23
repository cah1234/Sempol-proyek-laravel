<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'pickup_method',
        'items',
        'total_price',
        'pickup_time', // ← PASTIKAN ADA
        'notes',
        'status'
    ];

    protected $casts = [
        'items' => 'array',
        'total_price' => 'decimal:2',
        'pickup_time' => 'datetime', // ← PASTIKAN INI
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}