<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function editPasswordUser()
    {
        if (auth()->user()->roles === 'instructor') {
            return redirect('instructor/change-password');
        }
        return view('auth.changePassUser');
    }
    public function editPasswordInstructor()
    {
        return view('auth.changePassInstructor');
    }

    public function changePassword(Request $request) {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->old_password, auth()->user()->password )) {
            return back()->with('fail', "Old Password Doesn't' Match");
        }
        User::where('id', auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        return back()->with('success_pass', "Password Change Successfully");
    }
}
