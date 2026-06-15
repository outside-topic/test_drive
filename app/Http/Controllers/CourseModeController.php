<?php

namespace App\Http\Controllers;

use App\Models\CourseMode;
use Illuminate\Http\Request;

class CourseModeController extends Controller
{
    
    public function store(Request $request){

        $attributes = $request->validate([
            "name" => ["required"],
            "description" => ["nullable"],
            "status" => ["nullable"]
        ]);

        $attributes["status"] = $request->has("status");

        CourseMode::create($attributes);

        return back()->with('success', 'Course mode added successfully');

    }

    public function edit(CourseMode $coursemode){
        
        return view("pages.admin.course-mode-edit", compact('coursemode'));
    }

    public function update(CourseMode $coursemode, Request $request){

        $attributes = $request->validate([
            "name" => ["required"],
            "description" => ["nullable"],
            "status" => ["nullable"]
        ]);

        $attributes["status"] = $request->has("status");

        // dd($attributes);

        $coursemode->update($attributes);

        return redirect("/admin/course-mode")->with('success', 'Course mode updated successfully');
    }

    public function destroy(CourseMode $coursemode){
        $coursemode->delete();
        return back()->with('success', 'Course mode deleted successfully');
    }

}
