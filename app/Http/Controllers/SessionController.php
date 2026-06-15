<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    
    public function create(Request $request){

        $attributes = $request->validate([
            "email" => ['required', 'email'],
            "password" => ['required']
        ]);

        $isRemembered = $request->remember === "on" ? true : false;


        if(!Auth::attempt($attributes, $isRemembered)){
            throw ValidationException::withMessages(["email" => "Those credentials does not match"]);
        }

       $request->session()->regenerate();

       return redirect('/admin')->with('success', 'Logged in successfully');

    }

    public function destroy(){
        Auth::logout();

        return redirect('/')->with('success', 'Logged out successfully');
    }

}
