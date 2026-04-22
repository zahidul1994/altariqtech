<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,  HasRoles;
    protected $dates = ['deleted_at'];
     use SoftDeletes;
    protected $fillable = [
        'id',
        'name',
        'phone',
        'username',
        'user_type',
        'last_login',
        'ip_address',
        'email',
        'image',
        'id_number',
        'password',
        'remember_token',
         'language',
         'created_user_id',
         'updated_user_id',
         'is_notify',
         'hide_number',
         'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',

    ];
   

    public function profile(){
        return $this->hasOne(Profile::class);
    }
    public function setting(){
        return $this->hasOne(Setting::class,'user_id');
    }
    public function blogs(){
        return $this->hasMany(Blog::class,'created_user_id');
    }
    
}
