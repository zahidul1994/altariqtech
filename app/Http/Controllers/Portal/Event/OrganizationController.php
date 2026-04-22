<?php

namespace App\Http\Controllers\Portal\Event;

use Exception;
use App\Helpers\Helper;
use App\Models\Organization;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use App\Models\AccessoryVariant;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use App\Models\AccessoryVariantPrice;
use Illuminate\Support\Facades\Redirect;


class OrganizationController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:organization-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:organization-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:organization-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:organization-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Organization::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('organization_name', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'organization_name', 'type', 'slug',  'photo', 'status', 'owner_phone')->latest()->paginate($limit);
            }

            return view('backend.common.events.organizations.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.events.organizations.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'organization_name' => 'required|min:3|max:191|unique:organizations,organization_name',
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'owner_name' => 'required',
            'slug' => 'required|unique:organizations,slug',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        try {
            DB::beginTransaction();
            $list = new Organization();
            $list->organization_name = $request->organization_name;
            $list->type = $request->type;
            $list->organization_start_date = $request->organization_start_date;
            $list->owner_name = $request->owner_name;
            $list->owner_phone = $request->owner_phone;
            $list->owner_email = $request->owner_email;
            $list->address = $request->address;
            $list->web_url = $request->web_url;
            $list->slug = Generate::Bnslug($request->slug);
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($request->has('photo')) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->organization_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema;
            $list->status = $request->status;
            $list->created_user_id  =  Auth::id();
            $list->updated_user_id  =  Auth::id();
            $list->save();

            DB::commit();
            return response()->json([
                'success' => true,

            ], 201);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Organization::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.events.organizations.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'organization_name' => 'required|min:3|max:191|unique:organizations,organization_name,' . $id,
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'owner_name' => 'required',
            'slug' => 'required|unique:organizations,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        try {
            DB::beginTransaction();
            $list = Organization::findOrFail($id);
            $list->organization_name = $request->organization_name;
            $list->type = $request->type;
            $list->organization_start_date = $request->organization_start_date;
            $list->owner_name = $request->owner_name;
            $list->owner_phone = $request->owner_phone;
            $list->owner_email = $request->owner_email;
            $list->address = $request->address;
            $list->web_url = $request->web_url;
            $list->slug = Generate::Bnslug($request->slug);
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                 ImageService::deleteImage($list->photo);
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->organization_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema;
            $list->status = $request->status;
            $list->updated_user_id  =  Auth::id();
            $list->save();

            DB::commit();
            return response()->json([
                'success' => true,

            ], 201);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $organization = Organization::findOrFail($id);
            ImageService::deleteImage($organization->photo);
            $organization->delete();
            return response()->json([
                'success' => true,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
   
    public function allOrganization()
    {
        try {
            $organizations = Organization::whereStatus(1)->select('id', 'organization_name')->get();
            return response()->json($organizations, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
