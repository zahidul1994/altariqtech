<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Service\AuthService;
use App\Service\ImageService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Sohibd\Laravelslug\Generate;



class ServiceController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:service-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:service-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:service-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:service-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
{

        try {
            if ($request->ajax()) {
                $query = Service::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('service_name', 'like', '%' . $keyword . '%');
                    $query->orWhere('publish_date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'service_name', 'slug',  'photo', 'status','language','minimum_price','icon_name')->latest()->paginate($limit);
            }

            return view('backend.common.services.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.services.create');
    }
    public function duplicate()
    {
        return view('backend.common.services.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'service_name' => ['required', 'min:3', 'max:191', Rule::unique('services')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'minimum_price' => 'required|numeric|min:0',
            'language' => 'required',
            'keyword' => 'required',
            'slug' => ['required', Rule::unique('services')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })],
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

        $slug = Generate::Bnslug($request->slug);
        $path = url('/service/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = new Service();
            $list->service_name = $request->service_name;
            $list->language = $request->language;
            $list->minimum_price = $request->minimum_price;
            $list->slug = $slug;
             $list->icon_name = $request->icon_name;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            } else {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->card_information = json_encode($request->card_information);
            $list->meta_title = $request->meta_title ?: $request->service_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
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
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Service::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.services.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'service_name' => ['required', 'min:3', 'max:191', Rule::unique('services')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })->ignore($id)],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'minimum_price' => 'required|numeric|min:0',
            'language' => 'required',
            'keyword' => 'required',
            'slug' => ['required', Rule::unique('services')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })->ignore($id)],
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

        $slug = Generate::Bnslug($request->slug);
        $path = url('/service/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = Service::findOrFail($id);
            $list->service_name = $request->service_name;
            $list->language = $request->language;
            $list->minimum_price = $request->minimum_price;
            $list->icon_name = $request->icon_name;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
             if (filled($request->photo) && $request->photo != $list->photo) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
             if(filled($request->photo_url)) {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->card_information = json_encode($request->card_information);
            $list->meta_title = $request->meta_title ?: $request->service_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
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
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $service = Service::findOrFail($id);
            $service->delete();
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

    

    private function makeSchemaMarkup($data, $path)
    {

        

        $schema = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "WebPage",
                    "@id" => $path,
                    "url" => $path,
                    "name" => $data['meta_title'] ?? 'Default Title',
                    "description" => $data['meta_description'] ?? 'Default Description',
                    "inLanguage" => "bn",
                    "mainEntity" => [
                        "@type" => "WebPage",
                        "name" => $data['service_name'] ?? 'Default Service Name',
                        "description" => $data['introduction'] ?? 'Default Service Description',
                        "startDate" => $data['created_at'] ?? date('Y-m-d'),

                    ]
                ],
                
                [
                    "@type" => "Organization",
                    "name" => "SohiBD",
                    "url" => url('/'),
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => url('/storage/uploads/logo.svg')
                    ]
                ]
            ]
        ];

        return json_encode($schema);
    }

public function allService()
    {
        try {
            $services = Service::select('id', 'service_name')->get();
            return response()->json($services, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

}
