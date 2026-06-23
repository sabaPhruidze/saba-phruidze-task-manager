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
        // will return new password
        $request->user()->update([
            'password' => Hash::make($data['new_password']),
        ]);
        return redirect()->route('profile.edit'); //for this time
    }
}
