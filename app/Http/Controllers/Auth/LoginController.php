<?php
namespace App\Http\Controllers\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Profile;
use App\Models\FcmToken;
use Illuminate\Http\Request;
use App\Service\FirebaseService;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use App\Notifications\Usernotification;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Mpdf\Tag\A;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    use AuthenticatesUsers;


    protected $redirectTo = RouteServiceProvider::HOME;
    protected function redirectTo()
    {
        Toastr::success("Successfully Login", "Success");
        if (Auth::check()) {
            return $this->redirectTo = route('portal.dashboard');
        } else {
            return  redirect()->intended('login');
        }
    }



    public function login(Request $request)
    {
      
        $this->validate($request, [
            'email'   => 'required|email|exists:users,email',
            'password' => 'required|min:6|max:30'
        ]);
        $remember = (!empty($request->remember)) ? TRUE : FALSE;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => 1], $remember)) {
                   User::find(Auth::id())->update(['ip_address' => $request->ip(), 'last_login' => now()]);
            if (Auth::check() && Auth::user()->is_notify == 1) {
                if (filled($request->fcm_token)) {
                    $check = FcmToken::whereUserId(Auth::id())->where('fcm_token', $request->fcm_token)->first();
                    if (!$check) {
                        FcmToken::create([
                            'user_id' => Auth::id(),
                            'fcm_token' => $request->fcm_token,
                            'device_type' => $request->header('User-Agent') ?: null,
                            'ipaddress' => $request->ip() ?: null,
                        ]);
                    }
                }
             foreach (FcmToken::whereUserId(Auth::id())->get() as $token) {
                $title = 'Login Alert';
                $body = ' You have successfully logged in to your account.';
                FirebaseService::sendMessageWithToken($token->fcm_token, $title, $body);
            }
                User::find(Auth::id())->update(array('last_login' => now()));
                return  redirect()->intended('portal/dashboard');
            } else {

                return  redirect()->intended('login');
            }
        }
        if (!User::where('email', $request->email)->where('status', '<>', 0)->first()) {
            return redirect()->back()
                ->withErrors([
                    'status' => "This Account Inactive. Please Contact Your Administrator",
                ]);
        }
        if (!User::where('email', $request->email)->where('status', '<>', 2)->first()) {
            return redirect()->back()
                ->withErrors([
                    'status' => "This Account Has Been Suspended",
                ]);
        } else {
            return redirect()->back()
                ->withErrors([
                    'status' => "Email Or Password Invalid !!",
                ]);
        }
    }


    
    public function socialLogin($social)
    {
        return Socialite::driver($social)->redirect();
    }

    public function handleProviderCallback($social)
    {
        $userSocial = Socialite::driver($social)->user();
        
        $user = User::where(['email' => $userSocial->getEmail()])->first();
        if ($user && $user->status==2) {
            return redirect()->back()
                ->withErrors([
                    'status' => "Your Account De-Active",
                ]);
        }
        elseif($user){
            Auth::login($user);
            if (Auth::check() && (Auth::user()->user_type === 'User')) {
                return redirect('/user/dashboard');
            }else{
                return redirect('/portal/dashboard');                
            }
                    
        }
        else{
           
          $user= User::create([
                'name' => $userSocial->getName(),
                'phone' =>  $userSocial->getId() ?? '017'.rand(10000000,99999999),
                'email' =>  $userSocial->getEmail(),
                'email_verified_at' => Carbon::now(),
                'username' => $userSocial->getName().rand(1000,9999).uniqid(date('his')),
                'id_number' => IdGenerator::generate(['table' => 'users', 'field' => 'id_number', 'length' => 10, 'prefix' => '100', 'reset_on_prefix_change' => true]),
                'image' => $userSocial->getAvatar(),
                'password' => bcrypt(12345678),
                'created_user_id' =>1,
                'updated_user_id' =>1,
                 'status' =>1
            ]);
             $profile = new Profile();
                $profile->user_id = $user->id;
                $profile->gender = 'Male';
                $profile->save();
            Auth::login($user);
            return redirect()->intended('/portal/dashboard');
        }
    }
  


    public function logout(Request $request)
    {
        User::find(Auth::id())->update(array('remember_token' => null));
        Auth::logout();
        $request->session()->invalidate();
      return  redirect()->intended('login');
    }
}
