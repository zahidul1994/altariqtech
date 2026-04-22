<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;

class SettingController extends Controller
{
   public function setting()
    {
       $setting=Helper::setting();

        return response()->json($setting);
    }


}