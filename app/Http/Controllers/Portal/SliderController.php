<?php
namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Slider;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class SliderController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        
    }
    public function index(Request $request)
    {

        try {
            $User = $this->User;
          
                $data = Slider::with('user')->latest();
           
            if ($request->ajax()) {

                return Datatables::of($data)
                    ->addIndexColumn()
                
    ->addColumn('action', function ($data) {
    $edit = '<a href="'.route(request()->segment(1).'.slider-management.edit',$data->id).'" class="btn btn-info btn-sm" style="width:30px; padding: 5px"><i class="fa fa-edit"></i></a>';

    $duplicate = '<a href="'.route(request()->segment(1).'.duplicateSlider',$data->id).'" class="btn btn-dark btn-sm" style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-copy"></i></a>';

    $delete = '<button class="btn btn-danger btn-sm delete-btn" data-url="'.route(request()->segment(1).'.slider-management.destroy',$data->id).'"style="width:30px; padding: 5px;  margin-left:2px"> <i class="fa fa-trash"></i></button>';
    
    return $edit.$duplicate.$delete;
})
                    ->addColumn('status', function ($data) {
                        if ($data->status == 0) {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        } else {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" checked="" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        }
                    })
                    ->addColumn('image', function ($data) {
                        return '<a title="Click for View" data-lightbox="roadtrip" href="' . asset($data->image) . '"><img id="demo-test-gallery" class="border-radius-lg shadow demo-gallery" src="' . asset($data->image) . '" height="40px" width="40px"  />';

                    })
                    ->rawColumns(['image', 'action', 'status'])
                    ->make(true);
            }

            return view('backend.common.sliders.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create()
    {
        
        return view('backend.common.sliders.create');
    }
 

    public function store(Request $request)
    {
        $request->validate([
            'head_line_one' => 'nullable|string|max:255',
            'head_line_two' => 'nullable|string|max:255',
            'short_text' => 'nullable|string|max:1000',
            'link_one' => 'nullable|string|max:255',
            'link_one_text' => 'nullable|string|max:255',
            'link_one_icon' => 'nullable|string|max:255',
            'link_two' => 'nullable|string|max:255',
            'link_two_text' => 'nullable|string|max:255',
            'link_two_icon' => 'nullable|string|max:255',
            'tags' => 'nullable',
            'photo_link' => 'nullable|string|max:500',
            'image' => 'required|string|min:1',
        ]);

        $tags = $request->input('tags');
        if (is_array($tags)) {
            $request->merge(['tags' => implode(',', $tags)]);
        }

        try {
            DB::beginTransaction();
            $slider = new Slider();
            $slider->user_id = $this->User->id;
            $slider->created_user_id = $this->User->id;
            $slider->head_line_one = $request->head_line_one;
            $slider->link_one_text = $request->link_one_text;
            $slider->head_line_two = $request->head_line_two;
            $slider->link_one = $request->link_one;
            $slider->link_one_icon = $request->link_one_icon;
            $slider->link_two = $request->link_two;
            $slider->link_two_text = $request->link_two_text;
            $slider->link_two_icon = $request->link_two_icon;
            $slider->short_text = $request->short_text;
            $slider->tags = $request->tags;
            $slider->photo_link = $request->photo_link;
            $slider->image = $request->image;
            $slider->save();
            DB::commit();

            Toastr::success("Slider Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.slider-management.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $data = Slider::findOrFail($id);
            return view('backend.common.sliders.show')->with('slider', $data);
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function duplicate($id)
    {
        try {
            $data = Slider::findOrFail($id);
            return view('backend.common.sliders.duplicate')->with('slider', $data);
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function edit($id)
    {
        try {
            $data = Slider::findOrFail($id);
            return view('backend.common.sliders.edit')->with('slider', $data);
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'head_line_one' => 'nullable|string|max:255',
            'head_line_two' => 'nullable|string|max:255',
            'short_text' => 'nullable|string|max:1000',
            'link_one' => 'nullable|string|max:255',
            'link_one_text' => 'nullable|string|max:255',
            'link_one_icon' => 'nullable|string|max:255',
            'link_two' => 'nullable|string|max:255',
            'link_two_text' => 'nullable|string|max:255',
            'link_two_icon' => 'nullable|string|max:255',
            'tags' => 'nullable',
            'photo_link' => 'nullable|string|max:500',
            'image' => 'required|string|min:1',
        ]);

        $tags = $request->input('tags');
        if (is_array($tags)) {
            $request->merge(['tags' => implode(',', $tags)]);
        }

        try {
            DB::beginTransaction();
            $slider = Slider::findOrFail($id);
            $slider->head_line_one = $request->head_line_one;
            $slider->link_one_text = $request->link_one_text;
            $slider->head_line_two = $request->head_line_two;
            $slider->link_one = $request->link_one;
            $slider->link_one_icon = $request->link_one_icon;
            $slider->link_two = $request->link_two;
            $slider->link_two_text = $request->link_two_text;
            $slider->link_two_icon = $request->link_two_icon;
            $slider->short_text = $request->short_text;
            $slider->tags = $request->tags;
            $slider->photo_link = $request->photo_link;
            $slider->image = $request->image;
            $slider->save();
            DB::commit();

            Toastr::success("Slider Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.slider-management.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

public function destroy($id)
{
    try {

        $slider = Slider::findOrFail($id);

        $slider->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slider deleted successfully'
        ]);

    } catch (Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
    public function updateStatus(Request $request)
    {
        $slider = Slider::findOrFail($request->id);
        $slider->status = $request->status;
        if ($slider->save()) {
            return 1;
        }
        return 0;
    }
}