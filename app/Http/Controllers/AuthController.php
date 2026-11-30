<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.signup'); }
    public function showLogin() { return view('auth.login'); }

    public function register(Request $request){
        $data = $request->validate(
            [
                'username' => ['required' , 'string' , 'max:255'],
                'email' => ['required' , 'email' , 'max:255'  , 'unique:users'],
                'password' => ['required' , 'confirmed' , Password::min(8)]
            ]
        );
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.main-dashboard');
    }

    public function login(Request $request){
        $credensials = $request->validate([
            'email' => ['required' , 'email'],
            'password' =>  ['required']
        ]);

        if(Auth::attempt($credensials , $request->boolean('remember'))){
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.main-dashboard'));
        }

        return back()
        ->withErrors(['email' => 'Email atau Password salah coba lagi'])
        ->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
