<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;

class LanguageController extends Controller
{
    public function change(Request $request, $locale)
    {
        // Desteklenen diller listesinde olup olmadığını kontrol edin
        // (opsiyonel ama iyi bir pratiktir)
        if (!in_array($locale, Config::get('app.supported_locales'))) {
            abort(400);
        }

        Session::put('locale', $locale);

        return redirect()->back(); // Kullanıcıyı geldiği sayfaya geri yönlendir
    }
}
