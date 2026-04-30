<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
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



class GalleryController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:gallery-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:gallery-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:gallery-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:gallery-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
{

        try {
            if ($request->ajax()) {
                $query = Gallery::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('title', 'like', '%' . $keyword . '%');
                    $query->orWhere('description', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'title', 'slug',  'photo', 'status','language')->latest()->paginate($limit);
            }

            return view('backend.common.galleries.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.galleries.create');
    }
    public function duplicate()
    {
        return view('backend.common.galleries.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => ['required', 'min:3', 'max:191', Rule::unique('galleries')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'language' => 'required',
            'keyword' => 'required',
            'images.*' => 'required',
            'slug' => ['required', Rule::unique('galleries')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })],
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $photos=array();
        $imagesData = $request->input('images', []);
        if(is_array($imagesData)){
            for ($i = 0; $i < count($imagesData); $i++) {
                $photos[] = ImageService::ajaxImageStore($imagesData[$i]['encoded']);
            };
        }
        $slug = Generate::Bnslug($request->slug);
        $path = url('/gallery/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = new Gallery();
            $list->title = $request->title;
            $list->language = $request->language;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            } else {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->images = json_encode($photos);
            $list->meta_title = $request->meta_title;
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
            $data = Gallery::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.galleries.edit');
    }


    public function update(Request $request, $id)
    {
      
        $this->validate($request, [
            'title' => ['required', 'min:3', 'max:191', Rule::unique('galleries')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })->ignore($id)],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'language' => 'required',
            'keyword' => 'required',
            'slug' => ['required', Rule::unique('galleries')->where(function ($query) use ($request) {
                return $query->where('language', $request->language);
            })->ignore($id)],
        ]);
         $list = Gallery::findOrFail($id);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

         $photos=array();
         $newImage=array();
        $imagesData = $request->input('images', []);
            for ($i = 0; $i < count($imagesData); $i++) {
                $newImage[] = ImageService::ajaxImageStore($imagesData[$i]['encoded']);
            };
        $slug = Generate::Bnslug($request->slug);
        $path = url('/gallery/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
$photos = array_merge($list->images ? json_decode($list->images, true) : [], $newImage);
        try {
            DB::beginTransaction();
           
            $list->title = $request->title;
            $list->language = $request->language;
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
            $list->images = json_encode($photos);
            $list->meta_title = $request->meta_title ?: $request->title;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->meta_title = $request->meta_title;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
            $list->status = $request->status;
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
            $gallery = Gallery::findOrFail($id);
            $gallery->delete();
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


    public function deleteGalleryPhoto(Request $request)
    {
        $photo = $request->input('photo');
        try {
            $gallery = Gallery::whereJsonContains('images', $photo)->first();
            if ($gallery) {
                $photos = json_decode($gallery->images, true);
                if (($key = array_search($photo, $photos)) !== false) {
                    unset($photos[$key]);
                    $gallery->images = json_encode(array_values($photos));
                    $gallery->save();
                    ImageService::deleteImage($photo);
                    return response()->json(['message' => 'Photo deleted successfully']);
                }
            }
            return response()->json(['message' => 'Photo not found'], 404);
        } catch (Exception $e) {
            Log::error('Error deleting photo: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred while deleting the photo'], 500);
        }
    }
}
