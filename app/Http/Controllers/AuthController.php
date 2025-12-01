<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function register(){
        return view("auth.register");
    }

    public function registerPost(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "password" => "required|confirmed|min:6"
        ]);

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password)
        ]);

        Auth::login($user);

        return redirect()->route("dashboard")->with("success","User registered successfully.");
    }

    public function dashboard()  
    {
        return view("dashboard");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('register');
    }

    public function login(Request $request)
    {
        return view("auth.login");
    }

    public function loginPost(Request $request)
    {
    $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);

    if (Auth::attempt([
        "email" => $request->email,
        "password" => $request->password
    ])) {
        return redirect()->route("dashboard")->with("success", "User Login Successfully");
    }

    return back()->with("error", "Username or password invalid");
    }


}
