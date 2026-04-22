<?php
namespace App\Models\Locations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class District extends Model
{
   use HasFactory;
    protected $casts = [
        'created_at' =>  'datetime:dS F, Y, H:i a',
    ];

    public function division(){
        return $this->belongsTo(Division::class,'division_id','id');
    }
}
