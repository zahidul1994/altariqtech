<?php
namespace App\Service;

use App\Models\Color;

class ColorService
{
    public static function getColorName($id){


        return Color::find($id)->color_name ?? 'Unknown Color';

  }


}
