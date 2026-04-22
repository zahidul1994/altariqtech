<?php
namespace App\Service;

use App\Models\Size;

class SizeService
{
    public static function getSizeName($id){


        return Size::find($id)->size ?? 'Unknown';

  }


}
