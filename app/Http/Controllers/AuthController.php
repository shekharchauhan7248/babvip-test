<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
         return view('auth.login');
    }
    
    public function login(LoginRequest $request)
    {

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            $request->session()->regenerate();
            // var_dump(auth()->user()->getAllPermissions());
            // dd(auth()->user()->getRoleNames());
            // ✅ Active check
            if (!auth()->user()->status) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Account is inactive'
                ]);
            }

            // ✅ Admin only
            // if (!auth()->user()->hasRole('Admin')) {
            //     Auth::logout();
            //     return back()->withErrors([
            //         'email' => 'Only admin can login'
            //     ]);
            // }

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
