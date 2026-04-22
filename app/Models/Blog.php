<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
 use SoftDeletes;
    protected $dates = ['deleted_at'];
    
   public function user(){
        return $this->belongsTo(User::class,'created_user_id','id')->select('id','name','user_type','email');
    } 
    public function comments(){
        return $this->hasMany(Comment::class,'blog_id','id')->where('status',1);
    }
    
}
