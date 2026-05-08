<?php

namespace App\Service;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    public static function authFilter($query)
    {
        if (Auth::user()->user_type == 'Staff') {
            $query->where('created_user_id', Auth::id())->orWhere('updated_user_id', Auth::id());
        }
        if (Auth::user()->user_type == 'User') {
            $query->where('created_user_id', Auth::id());
        }

        if(Auth::user()->user_type == 'Customer'){
            $query->where('customer_id', Auth::id());
        }


        return $query;
    }
}
