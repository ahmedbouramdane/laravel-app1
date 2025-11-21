<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show() {
        return view("profile.login");
    }

    public function login(Request $request) {
        $login = $request->login;
        $password = $request->password;
        $credentials = [
            'email' => $login,
            'password' => $password,
        ];
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return to_route('homepage')
            ->with('success', "Your login successfully | ".$login." .");
        }else {
            return back()->withErrors(
                ['login' => "Your email or password is incorrect"
                ])
            ->onlyInput("login");
        }
    }

    function logout() {
        Session()->flush();

        Auth::logout();

        return redirect()->route('login.show')
        ->with("success", "You are logout successfully");
    }
}
