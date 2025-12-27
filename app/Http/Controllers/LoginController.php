<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Route;



class LoginController extends Controller
{
    public function showLoginForm(){
        return view('Management.AdminLogin');
    }

    public function process_login(Request $req)
    {
        $req->validate([
            'admin_username' => 'required',
            'admin_email'    => 'required',
            'password' => 'required'
        ]);

        $credentials = $req->except(['_token']);

        $user = User::where('admin_username',$req->admin_username)->first();

        if (auth()->attempt($credentials)) {

            return redirect("/");

        }else{

            session()->flash('message', 'Invalid credentials');
            return redirect()->back();
        }

    }


    public function showSignUp(){
        return view ('Management.register');
    }

    public function process_signup(Request $req){
        $req->validate([
            'admin_username' => 'required',
            'admin_email'    => 'required',
            'password' => 'required'
        ]);

        try{
            User::create([
                'admin_username' =>trim($req->input('admin_username')),
                'admin_email'    =>strtolower($req->input('admin_email')),
                'password' =>bcrypt($req->input('password')),
            ]);

            session()->flash('message', 'Account created!');

        }catch(\Illuminate\Database\QueryException $e){
            session()->flash('message', 'Issues encountered...');
        }

        return redirect()->route('login');
    }

    public function logout(){
        \Auth::logout();
        return redirect()->route('login');
    }

    public function showLogout(){
        return view('Management.AdminLogin');
    }
}