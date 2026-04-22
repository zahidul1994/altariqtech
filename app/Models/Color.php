<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasFactory;

      public function user(){
        return $this->belongsTo(User::class,'superadmin_id','id')->select('id','name');
    }
}
