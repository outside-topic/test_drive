<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UniversityController extends Controller
{
    
    public function store(Request $request){
        $attributes = $request->validate([
            "name" => ['required'],
            "country" => ['required'],
            "url" => ['required'],
            "logo" => ['required'],
            "status" => ['nullable']
        ]);

        $logoUrl = $request->file('logo')->store('media', 'public');

        $attributes['logo'] = $logoUrl;

        $attributes['status'] = $request->has("status");

        // dd($attributes);

        University::create($attributes);

        return redirect('/admin/university')->with('success', 'University added successfully');
    }

    public function edit(University $university){

        return view("pages.admin.edit-university", compact('university'));

    }

    public function update(University $university, Request $request){
        $attributes = $request->validate([
            "name" => ['required'],
            "country" => ['required'],
            "url" => ['required'],
            "status" => ['nullable']
        ]);

        $attributes['status'] = $request->has("status");

        $university->update($attributes);

        return redirect('/admin/university')->with('success', 'University updated successfully');
    }

    public function updateLogo(University $university, Request $request){

        // delete exist one
        if(Storage::exists($university->logo)){
            Storage::delete($university->logo);
        }

        $path = $request->file('logo')->store('media', 'public');

        $university->update(['logo' => $path]);

        return redirect('/admin/university')->with('success', 'University logo updated successfully');

    }

    public function destroy(University $university){
        $university->delete();
        return redirect('/admin/university')->with('success', 'University deleted successfully');
    }

}
