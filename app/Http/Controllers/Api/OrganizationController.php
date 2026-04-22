<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Organization::with('user')->whereStatus(1)
            ->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('organization_name', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $events = $query->paginate($perPage);


        return response()->json($events);
    }

    public function latest()
    {
        
        $events = Organization::whereStatus(1)
            ->orderBy('organization_start_date', 'desc')
            ->take(18)
            ->get(['id', 'organization_name', 'introduction', 'slug', 'photo', 'organization_start_date', 'created_user_id']);


        return response()->json($events);
    }

     public function latestBySlug($slug)
    {
        
        $organization = Organization::whereSlug($slug)->select('id')->first();
        $latestOrganization = Organization::where('id', '!=', $organization->id)
            ->whereStatus(1)
            ->latest()
            ->take(12)
            ->get(['id', 'organization_name', 'slug', 'photo', 'introduction','type']);
        return response()->json($latestOrganization);
    }



}