<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\Car;
use App\Models\Procategory;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;


class ProCategoryController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:pro-category-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:pro-category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pro-category-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:pro-category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {

        try {
            $User = $this->User;
            $query = Procategory::with('user');
            $data = AuthService::authFilter($query);

            if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('pro-category-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.pro-category.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:35px; padding: 8px;"><i class="fa fa-edit"></i></a>
                            <a href='.url('info',$data->slug).' class="btn btn-info btn-sm waves-effect" style="width:35px; padding: 8px;"><i class="fa fa-eye"></i></a>
                            ';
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
                        return '<a title="Click for View" data-lightbox="roadtrip" href="' . ($data->image) . '"><img id="demo-test-gallery" class="border-radius-lg shadow demo-gallery" src="' . ($data->image) . '" height="40px" width="40px"  />';
                    })
                    ->rawColumns(['action', 'image', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.pro-category.index'), 'name' => "Pro Category"],
                ['name' => 'List'],
            ];

            return view('backend.common.pro_categories.index', compact('breadcrumbs'));
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.pro-category.index'), 'name' => "Pro Category"],
            ['name' => 'Create'],
        ];
        $cars = Car::whereStatus(1)->pluck('car_name', 'id');
        return view('backend.common.pro_categories.create', compact('breadcrumbs', 'cars'));
    }


    public function store(Request $request)
    {

        $this->validate($request, [
            'title' => 'required|min:1|max:198|unique:procategories',
            'slug' => 'required|min:1|max:198|unique:procategories',
            'image' => 'required',
            'car_ids.*' => 'required',
            'status' => 'required',
            'faq.*' => 'required',
            'answer.*' => 'required',

        ]);
        $faqs = $this->makeFaq($request->all());
        try {
            DB::beginTransaction();
            $procategory = new Procategory();
            $procategory->user_id = $this->User->id;
            $procategory->title =  $request->title;
            $procategory->slug = Generate::Bnslug($request->slug);
            $procategory->meta_title = $request->meta_title;
            $procategory->meta_description = $request->meta_description;
            $procategory->keyword = $request->keyword;
            $procategory->json_schema = $request->json_schema;
            $procategory->introduction = $request->introduction;
            $procategory->description = $request->description;
            $procategory->status = $request->status;
            $procategory->car_ids = json_encode($request->car_ids);
            $procategory->queries = json_encode($request->queries);
            $procategory->faqs = json_encode($faqs);
            $procategory->image = $request->image;
            $procategory->created_user_id = Auth::id();
            $procategory->updated_user_id = Auth::id();
            $procategory->save();
            DB::commit();
            if ($request->has('saveandback')) {
                Toastr::success("Pro Category Created Successfully  Done. Add  Another Pro Category", "Success");
                return redirect()->back();
            } else {
                Toastr::success("Pro Category Created Successfully", "Success");
                return redirect()->route(request()->segment(1) . '.pro-category.index');
            }
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }




    public function edit($id)
    {

        try {
            $query = Procategory::findOrFail(decrypt($id));
            $query['car_ids'] = json_decode($query->car_ids);
            $cars = Car::whereStatus(1)->pluck('car_name', 'id');
            return view('backend.common.pro_categories.edit', compact('cars'))->with('procategory', $query);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }
    public function update(Request $request, $id)
    {

        $this->validate($request, [
            'title' => 'required|min:1|max:198|unique:procategories,title,' . $id,
            'slug' => 'required|min:1|max:198|unique:procategories,slug,' . $id,
            'image' => 'required',
            'car_ids.*' => 'required',
            'status' => 'required',
            'description' => 'required|min:1',
            'faq.*' => 'required',
            'answer.*' => 'required',

        ]);
        $faqs = $this->makeFaq($request->all());
        try {
            DB::beginTransaction();
            $procategory = Procategory::findOrFail($id);
            $procategory->user_id = $this->User->id;
            $procategory->title =  $request->title;
            $procategory->slug = Generate::Bnslug($request->slug);
            $procategory->meta_title = $request->meta_title;
            $procategory->meta_description = $request->meta_description;
            $procategory->keyword = $request->keyword;
            $procategory->json_schema = $request->json_schema;
             $procategory->introduction = $request->introduction;
            $procategory->description = $request->description;
            $procategory->status = $request->status;
            $procategory->car_ids = json_encode($request->car_ids);
            $procategory->queries = json_encode($request->queries);
            $procategory->faqs = json_encode($faqs);
            $procategory->image = $request->image;
            $procategory->updated_user_id = Auth::id();
            $procategory->save();
            DB::commit();
            Toastr::success("Pro Category Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.pro-category.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function updateStatus(Request $request)
    {
        $data = Procategory::findOrFail($request->id);
        $data->status = $request->status;
        if ($data->save()) {
            return 1;
        }
        return 0;
    }


    public function makeFaq($request)
    {
        $faqs = [];
        foreach ($request['faq'] as $key => $faq) {
            $faqs[] = [
                'faq' => $faq,
                'answer' => $request['answer'][$key] ?? null,
            ];
        }
        return $faqs;
    }
}
