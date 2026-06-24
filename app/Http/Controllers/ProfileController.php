<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(), // passes login user ;
        ]);
    }
    public function update(ProfileRequest $request)
    {
        $data = $request->validated();
        // loggined person
        $user = $request->user();
        // password change only when new_pasword is filled
        if ($request->filled('new_password')) {
            $user->password = Hash::make($data['new_password']);
        }

        // profile upload saved in storage and path is saved in database
        if ($request->hasFile('upload_profile')) {
            $user->profile_photo = $request->file('upload_profile')->store('profile-photos', 'public');
        }

        if ($request->hasFile('upload_cover')) {
            $user->cover_photo = $request->file('upload_cover')->store('cover-photos', 'public');
        }
        // storage/app/public/profile-photos
        $user->save();
        return redirect()->route('profile.edit'); //for this time
    }
}
