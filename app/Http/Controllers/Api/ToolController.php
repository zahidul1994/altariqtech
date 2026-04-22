<?php
namespace App\Http\Controllers\Api;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ToolController extends Controller
{
    public function index(Request $request)
    {
       $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Page::whereStatus(1)->whereType('tool')->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('page_name', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $tools = $query->paginate($perPage);
        return response()->json($tools);
    }
}