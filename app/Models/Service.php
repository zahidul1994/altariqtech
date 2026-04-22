<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function user(){
        return $this->belongsTo(User::class,'created_user_id','id')->select('id','id_number','name','image','user_type','username');
    }
}
