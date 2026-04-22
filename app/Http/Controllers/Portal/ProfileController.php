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
use Sohibd\Laravelslug\Generate;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {
        try {
          $fcmTokens = FcmToken::whereUserId(Auth::id())->get();
          $currentIp=$request->ip();
           $settingInfo = Setting::first();
            $profileInfo= User::with('profile')->find(Auth::id());
            return view('backend.superadmin.setting.index',compact('settingInfo','profileInfo','fcmTokens','currentIp'));

        } catch (Exception $e) {

            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function profilesUpdate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|min:1|max:190',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'required|min:9|max:30|unique:users,phone,' . Auth::id(), // Fixed unique column to phone
            'username' => 'required|min:1|max:190|unique:users,username,' . Auth::id(), // Fixed unique column to username
            'gender' => 'required',
        ]);

        $user = User::find(Auth::id());
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->address = $request->address;
        $user->username = Generate::slug($request->username);
         $user->is_notify = $request->has('is_notify') ? 1 : 0; 
        $user->ip_address = $request->ip();

        if ($request->hasFile('image')) {
            $user->image = ImageService::uploadFileImage($request->image);
        }

        if ($user->save()) {
            $profile = Profile::whereUserId(Auth::id())->first();
            if (!$profile) {
                $profile = new Profile();
                $profile->user_id = Auth::id();
            }

            $profile->position = $request->position;
            $profile->gender = $request->gender;
           $profile->facebook_link = $request->facebook_link;
            $profile->linkedin_link = $request->linkedin_link;
            $profile->youtube_link = $request->youtube_link;
            $profile->github_link = $request->github_link;
            $profile->upwork_link = $request->upwork_link;
            $profile->description = $request->description;
            $profile->save();
            
            Toastr::success("Profile Update Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.profiles');

        } else {
            Toastr::success("Profile Update Fail", "Error");
            return redirect()->route(request()->segment(1) . '.profiles');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function passwordUpdate(Request $request)
    {

        $this->validate($request, [
            'password' => 'required|min:6|max:30',
            'confirm' => 'required|same:password',

          ]);
          if (!Hash::check($request->currentpassword, Auth::user()->password)) {
            Toastr::success("Current password wrong", "Warning");
            return redirect()->route(request()->segment(1) . '.profiles');
          } else {

            User::find(Auth::user()->id)->update(array('remember_token' => null));
            $userinfo = User::find(Auth::user()->id)->update(array(
              'password' => Hash::make($request->confirm),
            ));
          }
          if ($userinfo) {
            Toastr::success("Password change successfully done", "Success");
            Auth::logout();
            return back();

          }
    }

    public function deleteFcm($id)
    {
        try {
          $fcmToken = FcmToken::find($id);
          if ($fcmToken) {
            $fcmToken->delete();
            Toastr::success("Fcm Token Deleted Successfully", "Success");
            return back();
          } else {
            Toastr::error("Fcm Token Not Found", "Error");
            return back();
          }

        } catch (Exception $e) {

            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


}
