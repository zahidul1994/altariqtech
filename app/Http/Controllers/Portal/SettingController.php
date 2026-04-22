<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\User;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\FcmToken;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Service\ImageService;
use App\Helpers\Helper;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class SettingController extends Controller
{

    public function index(Request $request)
    {

        try {
            $fcmTokens = FcmToken::whereUserId(Auth::id())->get();
            $settingInfo = Setting::first();
            $check = Profile::whereUserId(Auth::id())->first();
            if (empty($check)) {
                $profile = new Profile();
                $profile->user_id = Auth::id();
                $profile->save();
            }
            $currentIp = $request->ip();
            $profileInfo = User::with('profile')->find(Auth::id());
            return view('backend.superadmin.setting.index', compact('settingInfo', 'profileInfo', 'fcmTokens', 'currentIp'));
        } catch (Exception $e) {

            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function settingUpdate(Request $request)
    {
       
        $this->validate(
            $request,
            [
                'company_name' => 'required|min:1|max:290',
                'website_name' => 'required|min:1|max:500',
                'website_title' => 'required|min:1|max:500',
                'prefix' => 'required|min:1|max:5',
                'currency_name' => 'required|min:1|max:20',
                'currency_icon' => 'required|min:1|max:16',
                'refer_amount' => 'required|numeric',
                'phone' => 'nullable|max:30',
                'email' => 'nullable|email|max:100',
                'office_phone' => 'nullable|max:50',
                'office_email' => 'nullable|email|max:100',
                'address' => 'nullable|max:500',
                'company_address' => 'nullable|max:300',
                'web_address' => 'nullable|max:400',
                'bin_number' => 'nullable|max:50',
                'vat_number' => 'nullable|max:30',
                'print_headline' => 'nullable|max:300',
                'print_message' => 'nullable',
                'print_first_note' => 'nullable|max:300',
                'print_second_note' => 'nullable|max:300',
                'sms_user' => 'nullable|max:100',
                'sms_password' => 'nullable|max:100',
                'api_key' => 'nullable|max:191',
                'api_secret' => 'nullable|max:191',
                'facebook' => 'nullable|max:300',
                'youtube' => 'nullable|max:300',
                'twitter' => 'nullable|max:300',
                'instagram' => 'nullable|max:300',
                'footer_information' => 'nullable|max:350',
                'json_schema' => 'nullable',
                'fb_page_id' => 'nullable|numeric',
                'google_tag_script' => 'nullable|max:500',
                'google_tag_manager' => 'nullable|max:350',
                'google_map_script' => 'nullable|max:500',
                'google_map_id' => 'nullable|max:191',
                'google_map_key' => 'nullable|max:191', 

            ]
        );

        try {
            DB::beginTransaction();
            $setting = Setting::firstOrFail();
            $setting->user_id = Auth::id();
            $setting->company_name = $request->company_name;
            $setting->project_name = $request->project_name;
            $setting->website_name = $request->website_name;
            $setting->website_title = $request->website_title;
            $setting->prefix = $request->prefix;
            $setting->owner_name = $request->owner_name;
            $setting->keyword = $request->keyword;
            $setting->canonical_tag = $request->canonical_tag;
            $setting->meta_description = $request->meta_description;
            $setting->phone = $request->phone;
            $setting->email = $request->email;
            $setting->office_phone = $request->office_phone;
            $setting->office_email = $request->office_email;
            $setting->address = $request->address;
            $setting->company_address = $request->company_address;
            $setting->web_address = $request->web_address;
            $setting->bin_number = $request->bin_number;
            $setting->vat_number = $request->vat_number;
            $setting->currency_name = $request->currency_name;
            $setting->currency_icon = $request->currency_icon;
            $setting->refer_amount = $request->refer_amount;
            $setting->hot_url = $request->hot_url;
            $setting->calendar_url = $request->calendar_url;
            $setting->print_headline = $request->print_headline;
            $setting->print_message = $request->print_message;
            $setting->print_first_note = $request->print_first_note;
            $setting->print_second_note = $request->print_second_note;
            $setting->fraud_api_user_name = $request->fraud_api_user_name;
            $setting->fraud_api_user_password = $request->fraud_api_user_password;
            $setting->fraud_api_user_key = $request->fraud_api_user_key;
            $setting->sms_user = $request->sms_user;
            $setting->sms_password = $request->sms_password;
            $setting->api_key = $request->api_key;
            $setting->api_secret = $request->api_secret;
            $setting->sender_id = $request->sender_id;
            $setting->sms_rate = $request->sms_rate;
            $setting->sms_type = $request->sms_type;
            $setting->sms_status = $request->sms_status;
            $setting->sms_text = $request->sms_text;
            $setting->facebook = $request->facebook;
            $setting->youtube = $request->youtube;
            $setting->twitter = $request->twitter;
            $setting->instagram = $request->instagram;
            $setting->github = $request->github;
            $setting->upwork = $request->upwork;
            $setting->linkedin = $request->linkedin;
            $setting->whatsapp = $request->whatsapp;
            $setting->footer_information = $request->footer_information;
            $setting->json_schema = $request->json_schema;
            $setting->fb_page_id = $request->fb_page_id;
            $setting->google_tag_script = $request->google_tag_script;
            $setting->google_tag_manager = $request->google_tag_manager;
            $setting->google_map_script = $request->google_map_script;
            $setting->google_map_id = $request->google_map_id;
            $setting->google_map_key = $request->google_map_key;
            $setting->background_image = $request->background_image;
            if ($request->hasFile('favicon')) {
                $setting->favicon = ImageService::uploadFileImage($request->favicon);
            }
            if ($request->hasFile('logo')) {

                $setting->logo = ImageService::uploadFileImage($request->logo);
            }
            if ($request->hasFile('logo')) {

                $setting->logo = ImageService::uploadFileImage($request->logo);
            }
            if ($request->hasFile('printing_logo')) {

                $setting->printing_logo = ImageService::uploadFileImage($request->printing_logo);
            }

            $setting->save();
            Cache::forget('setting');
            DB::commit();
            Toastr::success('Setting Update Successfully', 'Success');
            return redirect()->route(request()->segment(1) . '.setting');
        } catch (Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            Toastr::error($e->getMessage(), 'Error');
            return back();
        }
    }


    public function smtpIndex()
    {
        return view('backend.superadmin.setting.smtp');
    }

    public function envKeyUpdate(Request $request)
    {
        foreach ($request->types as $key => $type) {
            $this->overWriteEnvFile($type, $request[$type]);
        }

        Toastr::success("SMTP updated successfully", "Success");
        return back();
    }

    public function overWriteEnvFile($type, $val)
    {
        if (env('DEMO_MODE') != 'On') {
            $path = base_path('.env');
            if (file_exists($path)) {
                $val = '"' . trim($val) . '"';
                if (is_numeric(strpos(file_get_contents($path), $type)) && strpos(file_get_contents($path), $type) >= 0) {
                    file_put_contents(
                        $path,
                        str_replace(
                            $type . '="' . env($type) . '"',
                            $type . '=' . $val,
                            file_get_contents($path)
                        )
                    );
                } else {
                    file_put_contents($path, file_get_contents($path) . "\r\n" . $type . '=' . $val);
                }
            }
        }
    }

    public function settingData()
    {
        $setting=Helper::setting();

        return response()->json($setting);
    }
}
