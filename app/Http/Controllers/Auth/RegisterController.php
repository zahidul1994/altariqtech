<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;


class RegisterController extends Controller
{
   
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:prospective_customers'],
            'phone' => ['required', 'min:8','max:68', 'unique:prospective_customers'],

        ]);
    }


   public function showRegistrationForm()
    {
        
        return redirect()->route('login');
    }

}
