<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\User;
use App\Models\Admin;
use App\Helpers\Helper;
use App\Models\Profile;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class UserController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:user-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            $User = $this->User;
          
            if ($request->ajax()) {
              $query=User::with('profile')->whereNot('user_type','Superadmin');
               $data= AuthService::authFilter($query);
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('user-edit')) {
                            $btn = '<a href=' . url('author', $data->username). ' class="btn btn-success btn-sm waves-effect"  style="width:30px; padding: 5px"><i class="fa fa-eye"></i></a> <a href=' . route(request()->segment(1) . '.user.edit', (encrypt($data->id))) . ' class="btn btn-info btn-sm waves-effect"  style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-edit"></i></a> <a role="button" class="btn bg-gradient-primary" href='.url(request()->segment(1) . '/panel-login', (encrypt(@$data->id))).'  style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-user"></i></a>';
                        }
                        $btn .= '</span>';
                        return $btn;
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == 0) {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        } else {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" checked="" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        }
                    })
                    ->addColumn('image', function ($data) {
                        return '<a title="Click for View" data-lightbox="roadtrip" href="' . Storage::url($data->image) . '"><img id="demo-test-gallery" class="border-radius-lg shadow demo-gallery" src="' . Storage::url($data->image) . '" height="40px" width="40px"  />';
                    })


                    ->rawColumns(['image', 'action', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.user.index'), 'name' => "Employee"],
                ['name' => 'List'],
            ];
            return view('backend.common.users.index', compact('breadcrumbs'));
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create(){
        
            $roles = Role::pluck('name', 'name');
            return view('backend.common.users.create', compact('roles'));
       
    }

    
    public function store(Request $request)
    {

       
        $this->validate($request, [
            'language' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|min:9|max:30|unique:users,phone',
            'password' => 'required|min:6|max:40',
            'roles' => 'required',
            'gender' => 'required',
        ]);

        $name = $request->name;
        $password = Hash::make($request->password);
        $user = new User();
        $user->name = $name;
        $user->username = IdGenerator::generate(['table' => 'users', 'field' => 'username', 'length' => 8, 'prefix' => '000', 'reset_on_prefix_change' => true]);
        $user->status = $request->status;
        $user->language = json_encode($request->language);
        $user->user_type = $request->user_type;
        $user->is_notify = $request->is_notify;
        $user->email = $request->email;
        $user->email_verified_at = now();
        $user->phone = $request->phone;
        if ($request->hasfile('image')) {
            $this->validate($request, [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:8000',
            ]);
            $user->image = ImageService::uploadFileImage($request->image);
        }

        $user->ip_address = $request->ip();
        $user->password =  $password;
       if ($user->save()) {
            $profile = new Profile();
            $profile->user_id = $user->id;
            $profile->gender = $request->gender;
            $profile->save();
        }
        $user->assignRole($request->input('roles'));
        
        Toastr::success("User Created Successfully", "Success");
        return redirect()->route(request()->segment(1) . '.user.index');
    }

   
    public function show($id)
    {
       
        $userDetails = User::with('roles','permissions')->findOrFail(decrypt($id));
        return view('backend.common.users.show', compact('userDetails'));
    }

    public function edit($id)
    {
        $user = User::with('profile')->findOrFail(decrypt($id));
        $user['gender'] = $user->profile->gender ?? null;
        $user['language'] = json_decode($user->language, true);
        $userRole = $user->roles->pluck('name','name')->all();
        $role = Role::where('guard_name', 'web')->pluck('name', 'name');
     return view('backend.common.users.edit', compact('user'))->with('userRole', $userRole)->with('roles', $role);
    }

    
    public function update(Request $request, $id)
    {

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|min:9|max:30|unique:users,phone,' . $id,
            'roles' => 'required',
            'gender' => 'required',
            'user_type' => 'required',

        ]);

        $user = User::find($id);
        $name = $request->name;
        $user->name = $name;
         if ($request->hasfile('image')) {
            $this->validate($request, [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:8000',
            ]);
            if (Storage::exists($user->image)) {
                Storage::delete($user->image);
            }
            $user->image = ImageService::uploadFileImage($request->image);
        }
        $user->email = $request->email;
        $user->phone = $request->phone;
       $user->status = $request->status;
        $user->user_type = $request->user_type;
        $user->is_notify = $request->is_notify;
     
        if (!empty($request->password)) {
            $this->validate($request, [
                'password' => 'required|min:6|max:30',

            ]);
            $user->password = Hash::make($request->password);
        }
        $user->language = json_encode($request->language);
       $user->save();
        if ($user->save()) {
            $profile = Profile::whereuser_id($user->id)->first();
            if (empty($profile)) {
                $profile = new Profile();
                $profile->user_id = $user->id;
            }
            $profile->gender = $request->gender;
            DB::table('model_has_roles')->where('model_id', $id)->delete();
            $user->assignRole($request->input('roles'));
            $profile->save();
            Toastr::success("User Update Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.user.index');
        } else {
            Toastr::warning("User Update Fail", "Success");
            return redirect()->route(request()->segment(1) . '.user.index');
        }
    }
    public function updateStatus(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->status = $request->status;
        if ($user->save()) {
            return 1;
        }
        return 0;
    }
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }
    public function panelLogin($id)
    {
       Session::put('panelLogin',Auth::id());
        User::find(Auth::id())->update(array('remember_token' => null));
        Auth::logout();
        $user=User::find(decrypt($id));
        Auth::login($user);
        return redirect()->route('login')
            ->with('success', 'User logged in successfully');
    }
    public function myLogin($id)
    {
       
        $user=User::find(decrypt($id));
        Auth::login($user);
        session::forget('panelLogin');
        return redirect()->route('login')
            ->with('success', 'User logged in successfully');
    }
}
