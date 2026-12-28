<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Staff logins (admin only). */
class TeamController extends Controller
{
    public function index()
    {
        return view('admin.team', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => $request->string('email')->trim()->lower()->toString()]);
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', ...Catalog::slugs()])],
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users',
            'password' => 'required|string|min:10|max:72',
        ], ['email.unique' => 'That email already has a login.']);
        $admin = $data['role'] === 'admin';
        User::create(['role' => $admin ? 'admin' : 'doctor', 'therapist_slug' => $admin ? null : $data['role']] + $data);

        return back(303)->with('status', 'Login created. Share the password privately and ask them to change it.');
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Use My password to change your own.');
        $user->update($request->validate(['password' => 'required|string|min:10|max:72']));

        return back(303)->with('status', 'New password saved. They have been signed out everywhere.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'You can\'t remove your own login.');
        $user->delete();

        return back(303)->with('status', 'Login removed. Appointments are not affected.');
    }
}
