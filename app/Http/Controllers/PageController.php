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
            'name.required' => 'নাম প্রয়োজন',
            'name.min' => 'নাম কমপক্ষে ২ অক্ষরের হতে হবে',
            'email.required' => 'ইমেইল ঠিকানা প্রয়োজন',
            'email.email' => 'বৈধ ইমেইল ঠিকানা প্রদান করুন',
            'subject.required' => 'বিষয় প্রয়োজন',
            'subject.min' => 'বিষয় কমপক্ষে ৩ অক্ষরের হতে হবে',
            'message.required' => 'বার্তা প্রয়োজন',
            'message.min' => 'বার্তা কমপক্ষে ১০ অক্ষরের হতে হবে',
            'message.max' => 'বার্তা সর্বোচ্চ ১০০০ অক্ষরের হতে পারে',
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
                'message' => 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে! আমরা শীঘ্রই আপনার সাথে যোগাযোগ করব।'
            ], 200);

        } catch (Exception $e) {
            Log::error('Contact Form Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'বার্তা পাঠাতে ব্যর্থ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।'
            ], 500);
        }
    }

}
