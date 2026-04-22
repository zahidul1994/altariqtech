<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    private $User;
    function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:role-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }


    public function index(Request $request)
    {
       

        try {
            $User = $this->User;
             $roles = Role::where('guard_name', 'web')->orderBy('id', 'DESC')->latest();
            if ($request->ajax()) {
                return Datatables::of($roles)->addIndexColumn()
                    ->addColumn('action', function ($roles) use ($User) {
                        $btn = '';
                        if ($User->can('role-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.role.edit', encrypt($roles->id)) . ' class="btn btn-info btn-sm waves-effect" style="margin-left: 5px"><i class="fa fa-edit"></i></a>';
                        }
                        $btn .= '</span>';
                        return $btn;
                    })
                    ->addColumn('permission', function ($data) {
                        $info = [];
                        foreach ($data->permissions as $v) {
                            $info[] = '<span class="badge badge-primary">' . $v->name . '</span> ';

                        }
                        return $info;

                    })
                    ->addColumn('name', function ($data) {

                        return '<span class="badge badge-success">' . rtrim($data->name, $data->user_id) . '</span> ';

                    })
                    ->rawColumns(['action', 'permission', 'name'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.role.index'), 'name' => "Role"],
                ['name' => 'List'],
            ];
            return view('backend.common.roles.index', compact('breadcrumbs'));
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.role.index'), 'name' => "Role List"],
            ['name' => 'Create']
        ];
        $permission = Permission::get();
        return view('backend.common.roles.create', compact('permission', 'breadcrumbs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|min:1|max:100|unique:roles',
        'permissions' => 'required|array|min:1'
    ]);

    try {
        DB::beginTransaction();

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
        ]);

        $role->syncPermissions($request->input('permissions'));

        DB::commit();
        Toastr::success('Role Created Successfully');
        return redirect()->route(request()->segment(1) . '.role.index');

    } catch (Exception $e) {
        DB::rollBack();
        Toastr::error($e->getMessage(), "Error");
        return back();
    }
}

    public function edit($id)
    {
         $role = Role::find(decrypt($id));

      $permission = Permission::get();

       $rolePermissions = DB::table("role_has_permissions")
    ->where("role_id", $role->id)
    ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
    ->pluck('permissions.name')
    ->toArray();

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.role.index'), 'name' => "Role List"],
            ['name' => 'Edit']
        ];

        return view('backend.common.roles.edit', compact('role', 'permission', 'rolePermissions', 'breadcrumbs'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
   $id=decrypt($id);
    $request->validate([
        'permission.*' => 'required',
        'name' => 'required|min:1|max:100|unique:roles,name,' . $id,
    ]);

    try {
        DB::beginTransaction();

        // Find the role by ID and update its name
        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();

        // Sync the permissions with the updated role
        $role->syncPermissions($request->input('permissions'));

        DB::commit();

        Toastr::success('Role updated successfully.');
        return redirect()->route(request()->segment(1) . '.role.index');

    } catch (\Exception $e) {
        DB::rollBack();

        Toastr::error($e->getMessage(), 'Error');
        return back()->withInput();
    }
}

    public function destroy($id)
    {
        DB::table("roles")->where('id', $id)->delete();
        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
