<?php

namespace App\Http\Controllers;
use App\Models\Subscriber;
use App\Service\SeoService;
use Illuminate\Http\Request;


class SubscriberController extends Controller
{
    public function index(Request $request)
    {
        
       
            return view('frontend.subscriber.index');
        
       
    }

   

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);
 
       Subscriber::create([
            'email' => $request->email,
        ]);

        return view('frontend.subscriber.index')->with('success', 'Thank you for subscribing!');
    }
  
}
