<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Page;
use App\Models\Slider;
use App\Helpers\Helper;
use App\Models\Contact;
use App\Service\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class PageController extends Controller
{
    public function show(Request $request, $slug)
    {
        
        $data= Page::whereSlug($slug)->firstOrFail();
        
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
          if($slug==='contact-us'){
            return view('frontend.page.contact')->with('page', $data);
          }
         else {
            return view('frontend.page.show')->with('page', $data);
        }
        } else {
            abort(404);
        }
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:2',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255|min:3',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 2 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'subject.required' => 'Subject is required',
            'subject.min' => 'Subject must be at least 3 characters',
            'message.required' => 'Message is required',
            'message.min' => 'Message must be at least 10 characters',
            'message.max' => 'Message may not be greater than 1000 characters',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        try {
           $contact=new Contact();
            $contact->name=$data['name'];
            $contact->email=$data['email'];
            $contact->phone=$data['phone'] ?? null;
            $contact->subject=$data['subject'];
            $contact->ipaddress=$request->ip();
            $contact->message=$data['message'];
            $contact->status=0;
            $contact->save();
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully! We will get back to you soon.'
            ], 200);

        } catch (Exception $e) {
            Log::error('Contact Form Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send the message. Please try again.'
            ], 500);
        }
    }

}
