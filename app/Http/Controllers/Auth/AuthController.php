<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $attributes = $request->validated();
        if (! Auth::attempt($attributes)) {
            return back()
                ->withErrors(['email' => 'We were unable to authenticate you with the provided credentials'])
                ->onlyInput('email');// password must not return in login form
        }
        $request->session()->regenerate();

        return redirect()->intended(route('tasks.index'));
    }
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
