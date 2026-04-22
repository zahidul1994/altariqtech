<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;



class NotificationController extends Controller
{

    public function index()
    {
       try{
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Dashboard"],
            ['name' => 'Notification'],
        ];
            return view('backend.common.notifications.index', compact('breadcrumbs'));
        } catch (Exception $e) {
            
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }
    public function create()
    {
        auth()->user()->notifications()->delete();
        Toastr::error('Notification Delete successfully', "Warning");
        return back();
    }


}
