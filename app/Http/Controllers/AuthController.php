<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

public function register(Request $request)
{
    $request->validate([
        'name'=>'required',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|min:6',
        'role'=>'required|in:user,it_staff', // validācija
    ]);

    $user = User::create([
        'name' => $request->name,
        'email'=> $request->email,
        'password'=> Hash::make($request->password),
        'role'=> $request->role, // saglabā izvēlēto lomu
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard');
}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(Auth::attempt($request->only('email','password'))){
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->with('error','Nepareizi dati');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}