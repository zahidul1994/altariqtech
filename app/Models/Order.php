<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'service_id',
        'date',
        'status',
        'payment_status',
        'note',
        'discount',
        'sub_total',
        'payment_method',
        'payment_details',
        'working_address',
        'paid',
        'due',
        'total_days',
        'grand_total',
        'review_id',
        'is_seen',
        'created_user_id',
        'updated_user_id',
        'deleted_user_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'payment_details' => 'array',
        'working_address' => 'array',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id')->select('id', 'service_name', 'minimum_price', 'photo');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'created_user_id')->select('id', 'name','user_type', 'phone','email', 'image');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'order_id');
    }
}
