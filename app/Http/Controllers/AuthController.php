<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Cliente; // 🔥 IMPORTANTE


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }


public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    // 🔥 CREAR USUARIO UNA SOLA VEZ
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user'
    ]);

    // 🔥 CREAR CLIENTE AUTOMÁTICO
    Cliente::create([
        'nombre' => $request->name,
        'user_id' => $user->id,
        'activo' => 1
    ]);

    return redirect('/login')->with('success', 'Usuario creado');
}

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {

            if (Auth::user()->role == 'admin') {
                return redirect('/dashboard');
            } else {
                return redirect('/tienda');
            }
        }

        return back()->with('error', 'Datos incorrectos');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
