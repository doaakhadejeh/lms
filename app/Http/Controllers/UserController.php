<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function profile()
    {
        $user = Auth::user();
        return CustomHelper::success('User profile fetched', $user);
    }


    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string',
        ]);

        $user->update($validated);

        return CustomHelper::success('Profile updated successfully', $user);
    }


    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'old_password'    => 'required',
            'new_password'    => 'required|min:8|confirmed|different:old_password',
        ]);

        $user = Auth::user();

        if (! Hash::check($validated['old_password'], $user->password)) {
            return CustomHelper::error('Old password is incorrect', 401);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return CustomHelper::success('Password changed successfully');
    }
}
