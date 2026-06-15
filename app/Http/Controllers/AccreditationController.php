<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccreditationController extends Controller
{
    
    public function store(Request $request){
        $attributes = $request->validate([
            "title" => ["required"],
            "logo" => ["required"],
            "url" => ["nullable"],
            "description" => ["nullable"],
            "status" => ["nullable"]
        ]);

        $attributes["status"] = $request->has("status");

        // upload image
        $path = $request->file("logo")->store("media", "public");

        $attributes["logo"] = $path;

        Accreditation::create($attributes);

        return redirect("/admin/accreditation-list")->with('success', 'Accreditation added successfully');
    }

    public function edit(Accreditation $accreditation){
        return view("pages.admin.accreditation-edit", compact("accreditation"));
    }

    public function update(Accreditation $accreditation, Request $request){
        $attributes = $request->validate([
            "title" => ["required"],
            "url" => ["required"],
            "description" => ["required"],
            "status" => ["nullable"]
        ]);

        $attributes["status"] = $request->has("status");

        $accreditation->update($attributes);

        return redirect("/admin/accreditation-list")->with('success', 'Accreditation updated successfully');
    }

    public function changeLogo(Accreditation $accreditation, Request $request){

        // delete existing one
        Storage::delete($accreditation->logo);

        // save image
        $path = $request->file("logo")->store("media", "public");

        // update path
        $accreditation->update(["logo" => $path]);

        return redirect("/admin/accreditation-list")->with('success', 'Accreditation logo updated successfully'); 

    }

    public function destroy(Accreditation $accreditation){

        Storage::delete($accreditation->logo);

        $accreditation->delete();

        return back()->with('success', 'Accreditation deleted successfully');
    }

}
