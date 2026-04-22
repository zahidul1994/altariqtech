<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;



class Contact extends Model

{

  use SoftDeletes;

  protected $dates = ['deleted_at'];

  protected $fillable=[
     'user_id','created_user_id','email','name','phone','subject','reply','message','status','ipaddress'       

        ];

}

