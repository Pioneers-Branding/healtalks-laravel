<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function show()
    {
        return view('admin.account');
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            ['current_password' => 'required|current_password', 'password' => 'required|string|min:10|max:72'],
            ['current_password.current_password' => 'Your current password isn\'t right.']
        );
        $request->user()->update(['password' => $data['password']]);

        return back(303)->with('status', 'Password changed.');
    }
}
