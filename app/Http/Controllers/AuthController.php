<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $user = User::where('username', $request->username)->first();

    if (!$user) {
        return back()->with('error', 'Username not found.');
    }

    if (!Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Wrong password.');
    }

    session([
        'user_id' => $user->id,
        'username' => $user->username,
        'name' => $user->name,
        'role' => $user->role
    ]);

    return redirect('/dashboard');
}
public function logout()
{
    session()->flush();

    return redirect('/login');
}
}