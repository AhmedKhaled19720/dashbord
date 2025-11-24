<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Change application language
     */
    public function switchLanguage(Request $request, string $locale)
    {
        // Validate locale
        $supportedLocales = ['en', 'ar'];
        
        if (!in_array($locale, $supportedLocales)) {
            return back()->with('error', 'Invalid language');
        }

        // Set locale in session
        Session::put('locale', $locale);
        
        // Set locale in app
        App::setLocale($locale);

        return back();
    }
}













