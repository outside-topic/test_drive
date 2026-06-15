<?php

namespace App\Http\Controllers;

use App\Models\OfficeAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfficeAddressController extends Controller
{
    
    public function showAll(){
        $addesses = OfficeAddress::latest()->get();
        return view('pages.admin.office-address', compact('addesses'));
    }

    public function store(Request $request){
        $attributes = $request->validate([
            "office_name" => ['required', 'max:255'],
            "address" => ['required'],
            "email" => ['nullable', 'max:255'],
            "phone_1" => ['nullable'],
            "phone_2" => ['nullable'],
            "phone_3" => ['nullable'],
            "image" => ['required'],
            "status" => ['nullable']
        ]);

        // dd($request->file('image'));
        $path = $request->file('image')->store('media', 'public');
        $attributes['image'] = $path;

        // dd($request->status);

        $attributes['status'] = $request->has("status");

        

        OfficeAddress::create($attributes);

        return back()->with('success', 'Office address added');
    }

    public function edit(OfficeAddress $officeaddress){
        return view('pages.admin.office-address-edit' ,compact('officeaddress'));
    }

    public function details(OfficeAddress $officeaddress){
        return view('pages.admin.office-address-details' ,compact('officeaddress'));
    }

    public function update(OfficeAddress $officeaddress, Request $request){

        $attributes = $request->validate([
            "office_name" => ['required', 'max:255'],
            "address" => ['required'],
            "email" => ['nullable', 'max:255'],
            "phone_1" => ['nullable'],
            "phone_2" => ['nullable'],
            "phone_3" => ['nullable'],
            "status" => ['nullable']
        ]);

        // dd($request->file('image'));

        if($request->hasFile('image')){
            if(Storage::exists($officeaddress->image)){
                Storage::delete($officeaddress->image);
            }
            $path = $request->file('image')->store('media', 'public');
            // dd($path);
            $attributes['image'] = $path;
        }

        $attributes['status'] = $request->has('status');

        $officeaddress->update($attributes);

        return redirect('/admin/address-list')->with('success', 'Information updated');

    }

    public function destory(OfficeAddress $officeaddress){
        $officeaddress->delete();
        return back()->with('success', 'Address Deleted');
    }

}
