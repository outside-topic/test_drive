<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseBrochure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseBrochureController extends Controller
{


    public function store(Request $request){

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'brochure' => 'required|max:3000'
        ]);

        $brochureExists = CourseBrochure::where('course_id', $request->course_id)->first();

        if($brochureExists){
            return back()->with('error', 'Brochure Already Uploade for this course.');
        }

        if(!Course::find($request->course_id)){
            abort(403);
        }

        $path = $request->file('brochure')->store('courseBrochure', 'private');
        CourseBrochure::create([
            'course_id' => $request->course_id,
            'src' => $path
        ]);

        return back()->with('success', 'Brochure Added');
    }

    public function allBrochures(){
        $courses = Course::all(['name', 'id']);
        $brochures = CourseBrochure::with(['course'])->paginate(30);
        return view('pages.admin.brochure', compact(['brochures', 'courses']));
    }

    public function edit(CourseBrochure $coursebrochure){
        $courses = Course::all(['id','name']);
        return view('pages.admin.course-brochure-edit', compact(['courses', 'coursebrochure']));
    }

    public function view(CourseBrochure $coursebrochure){

        $path = $coursebrochure->src;

        if(!Storage::disk('private')->exists($path)){
            abort(404, 'File does not exists');
        }

        return response()->file(
            storage_path('app/private/'.$path)
        );
    }

    public function update(CourseBrochure $coursebrochure, Request $request){

        $request->validate([
            "brochure" => "required|max:3000"
        ]);

        // delete the existing one
        Storage::delete($coursebrochure->src);

        $path = $request->file('brochure')->store('courseBrochure', 'private');

        $coursebrochure->update([
            "src" => $path
        ]);

        return redirect('/admin/brochure')->with('success', 'Brochure Updated');
    }

    public function destroy(CourseBrochure $coursebrochure){
        Storage::delete($coursebrochure->src);
        $coursebrochure->delete();
        return back()->with('success', 'Brochure Deleted');
    }

}
