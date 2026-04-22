<?php

namespace App\Service;
use App\Models\RedirectUrl;
use Illuminate\Support\Facades\Redirect;

class RedirectService
{
    public static function checkRedirect($path){
            $newPath='/'.$path;
            $redirection = RedirectUrl::whereSlug($path)->orWhere('slug', $newPath)->first();
            if ($redirection) {
                $redirection->increment('view');
                return Redirect::to($redirection->redirect_url, 301);
            }
  }
  
    public static function checkRedirectPath($path){
              $newPath='/'.$path;
            $redirection = RedirectUrl::whereSlug($path)->orWhere('slug', $newPath)->first();
            if ($redirection) {
                $redirection->increment('view');
                return Redirect::to($redirection->redirect_url, 301);
            }else{
                abort(404);
            }
  }
  
    
}
