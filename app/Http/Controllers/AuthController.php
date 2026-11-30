<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerForm()
    {
        return view('register');
    }

    public function register(Request $request)
{
    $validated = $request->validate([
        'login' => 'required|string|max:255|unique:users,login',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $role = Role::where('name', 'user')->firstOrFail();

    $user = new User();

    $user->name = $validated['login'];
    $user->login = $validated['login'];
    $user->password = Hash::make($validated['password']);
    $user->role_id = $role->id;

    $user->save();

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->route('home');
}

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

    if (Auth::user()->is_blocked) {
        Auth::logout();

        return back()->withErrors([
            'login' => 'Ваш аккаунт заблокирован.',
        ])->onlyInput('login');
    }

    $request->session()->regenerate();

    return redirect()->route('home');
}

        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}