<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Service\AuthService;
use App\Service\ImageService;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Sohibd\Laravelslug\Generate;



class PageController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:page-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:page-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:page-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:page-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Page::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('page_name', 'like', '%' . $keyword . '%');
                    $query->orWhere('page_date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'page_name','type', 'slug',  'photo', 'status','page_link')->latest()->paginate($limit);
            }

            return view('backend.common.pages.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.pages.create');
    }
    public function duplicate()
    {
        return view('backend.common.pages.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'page_name' => [
                'required',
                'min:3',
                'max:191',
                Rule::unique('pages')->where(function ($query) use ($request) {
                    return $query->where('language', $request->language);
                }),
            ],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'language' => 'required',
            'page_link' => 'required|url|max:350',
            'slug' => 'required|string|max:191',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

        $slug = Generate::Bnslug($request->slug);
        $path = url('/page/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = new Page();
            $list->page_name = $request->page_name;
            $list->page_link = $request->page_link;
            $list->type = $request->type;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            } else {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->page_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
            $list->status = $request->status;
            $list->language = $request->language;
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
            $data = Page::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.pages.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'page_name' => [
                'required',
                'min:3',
                'max:191',
                Rule::unique('pages')->where(function ($query) use ($request) {
                    return $query->where('language', $request->language);
                })->ignore($id),
            ],
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'language' => 'required',
            'page_link' => 'required|url|max:350',
            'slug' => 'required|string|max:191',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
        $path = $request->page_link ?: url('/page/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = Page::findOrFail($id);
            $list->page_name = $request->page_name;
            $list->page_link = $request->page_link;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                ImageService::deleteImage($list->photo);
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            if (filled($request->photo_url)) {
                ImageService::deleteImage($list->photo);
                $list->photo = $request->photo_url;
            }

            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->page_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
            $list->status = $request->status;
             $list->type = $request->type;
             $list->language = $request->language;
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
            $page = Page::findOrFail($id);
            ImageService::deleteImage($page->photo);
            $page->delete();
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

    public function allHoliday()
    {
        try {
            $organizations = Page::whereStatus(1)->select('id', 'holiday_date')->get();
            return response()->json($organizations, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    private function makeSchemaMarkup($data, $path)
    {

        $faqs = [];
        if (isset($data['faqs']) && is_array($data['faqs'])) {
            foreach ($data['faqs'] as $faq) {
                $faqs[] = [
                    "@type" => "Question",
                    "name" => $faq['question'],
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => $faq['answer']
                    ]
                ];
            }
        }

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
                        "name" => $data['holiday_name'] ?? 'Default Page Name',
                        "description" => $data['introduction'] ?? 'Default Page Description',
                        "startDate" => $data['holiday_date'] ?? date('Y-m-d'),

                    ]
                ],
                [
                    "@type" => "FAQPage",
                    "mainEntity" => $faqs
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


    public function updatePageType($id, $type)
    {
        try {
            $page = Page::findOrFail($id);
            $page->type = $type;
            $page->save();
            return response()->json([
                'success' => true,
                'message' => 'Page type updated successfully',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
