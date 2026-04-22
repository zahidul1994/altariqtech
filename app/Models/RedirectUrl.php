<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedirectUrl extends Model
{
     public function user(){
        return $this->belongsTo(User::class,'user_id','id')->select('id','name');
    }

    protected $casts = [
        'created_at' => 'datetime:d-m-Y',
    ];


}
