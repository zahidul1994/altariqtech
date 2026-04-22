<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Exception;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    private $User;

    public function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();

            return $next($request);
        });

    }

    public function allLanguage()
    {
        try {
            $language = Language::select('id', 'shortname', 'language')->get();

            return response()->json($language, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
