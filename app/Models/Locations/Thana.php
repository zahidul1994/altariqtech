<?php

namespace App\Models\Locations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Thana extends Model
{
    use HasFactory;
    protected $casts = [
        'created_at' =>  'datetime:dS F, Y, H:i a',
    ];

    public function district(){
        return $this->belongsTo(District::class,'district_id','id');
    }
}
