<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function update(string $locale)
    {
        if (! in_array($locale, ['en', 'ka'], true)) {
            abort(404);
        }
        session(['locale' => $locale]);

        App::setLocale($locale);

        return back();
    }
}
