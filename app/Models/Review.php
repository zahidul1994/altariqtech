<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'service_id',
        'order_id',
        'customer_id',
        'rating',
        'comment',
        'reply',
        'customer_seen',
        'is_seen',
        'status',
        'created_user_id',
        'updated_user_id',
        'deleted_user_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
