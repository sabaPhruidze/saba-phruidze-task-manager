<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request):View
    {
        return view('profile.edit', [
            'user' => $request->user(), // passes login user ;
        ]);
    }
    public function update(ProfileRequest $request):RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        if($request->input('delete_image') === 'profile') {
            if($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = null;
            $user->save();
            return redirect()->route('profile.edit');
        }
        if ($request->input('delete_image') === 'cover') {
         if ($user->cover_photo) {
            Storage::disk('public')->delete($user->cover_photo);
         }

         $user->cover_photo = null;
         $user->save();

         return redirect()->route('profile.edit');
        }
        // storage/app/public/profile-photos
         // password change only when new_pasword is filled
        if ($request->filled('new_password')) {
            $user->password = $data['new_password'];
        }

        // profile upload saved in storage and path is saved in database
        if ($request->hasFile('upload_profile')) {
            $user->profile_photo = $request->file('upload_profile')->store('profile-photos', 'public');
        }

        if ($request->hasFile('upload_cover')) {
            $user->cover_photo = $request->file('upload_cover')->store('cover-photos', 'public');
        }
        $user->save();
        return redirect()->route('profile.edit');
    }
}
