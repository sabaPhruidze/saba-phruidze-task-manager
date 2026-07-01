<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function update(string $locale)
    {
        abort_unless(in_array($locale, ['en', 'ka', true], true), 400);
        session(['locale' => $locale]);

        App::setLocale($locale);

        return back();
    }
}
