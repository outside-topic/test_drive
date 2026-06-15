<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    
    public function store(Request $request){

        $attributes = $request->validate([
            "name" => ['required'],
            "email" => ['required', 'email'],
            "role" => ['required', Rule::in(['admin'])],
            "password" => ['required', 'min:6']
        ]);

        User::create($attributes);
        return redirect('/admin/all-users')->with('success', 'Admin user added successfully');
    }

    public function destroy(User $user){
        $user->delete();
        return redirect('/admin/all-users');
    }

    public function update(User $user, Request $request){
        $attributes = $request->validate([
            "name" => ['required'],
            "email" => ['required', 'email'],
            "role" => ['required', Rule::in(['admin'])],
        ]);

        $user->update($attributes);

        return redirect('/admin/all-users');
    }

}
