<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function registerPage()
    {
        return view('register');
    }

    public function loginPage()
    {
        return view('login');
    }

    public function register(Request $request)
    {
        // Handle registration logic
       $request->validate([
        "name"=>"required|string|max:255",
        "email"=>"required|email|unique:users,email",
        "password"=>"required|min:5|confirmed"
       ]);// For demonstration, return all request data
    
    User::create([
        "name" => $request->name,
        "email" => $request->email,
        "password" => Hash::make($request->password)
    ]);
        return redirect("/login-page")->with("success", "Successfully registered! Please log in.");
    }

    public function login(Request $request)
    {
        // Handle login logic
        $request->validate([
        "email"=>"required|email",
        "password"=>"required"
        ]);// For demonstration, return all request data
        $user = User::where("email", $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
                return back()->withErrors(["email"=>"Invalid credentials"])->withInput();
            } 
        return redirect("dashboard")->withCookie(cookie("user_id", $user->id, 60))
                                    ->withCookie(cookie("user_name", $user->name, 60));  //60 minutes
    
    }

    public function logout()
    {
        // Handle logout logic
        return redirect("/login-page")
        ->withCookie(cookie()->forget("user_id"))
        ->withCookie(cookie()->forget("user_name"));
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
