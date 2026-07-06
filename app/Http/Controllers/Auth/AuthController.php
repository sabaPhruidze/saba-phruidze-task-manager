<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        $user = User::query()
            ->whereNotNull('cover_photo')
            ->latest('updated_at')
            ->first();

        return view('auth.login', [
            'coverImage' => $user?->coverImageUrl() ?? asset('images/auth/login-cover.png'),
        ]);

    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        if (! Auth::attempt($attributes)) {
            return back()
                ->withErrors(['email' => 'We were unable to authenticate you with the provided credentials'])
                ->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('tasks.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
