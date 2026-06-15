<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseMode;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    
    public function store(Request $request){

        $attributes = $request->validate([
            "name" => ["required", "max:400"],
            "short_description" => ['nullable','max:500'],
            "introduction" => ['nullable'],
            "level" => ['nullable'],
            "duration" => ['nullable'],
            "intake" => ['nullable'],
            "awarded_by" => ['nullable','max:255'],
            "language" => ['nullable'],
            "category_id" => ['required'],
            "course_mode_id" => ['required'],
            "total_assignment" => ['nullable'],
            "unite_per_module" => ['nullable'],
            "credits" => ['nullable'],
            "capacity" => ['nullable'],
            "arp_ect" => ['nullable'],
            "total_unit" => ['nullable'],
            "total_ect" => ['nullable'],
            "university_id" => ['required'],
            "action_research_paper" => ['nullable'],
            "assign_details" => ['nullable'],
            "program_fee" => ['required'],
            "special_fee" => ['nullable'],
            "currency" => ['nullable'],
            "start_date" => ['nullable'],
            "end_date" => ["nullable"],
            "enroll_close" => ['nullable'],
            "timezone" => ['nullable'],
            "image" => ['nullable'],
            "status" => ['required'],
            "sholarship" => ['nullable']
        ]);

        // dd($request);

        $attributes["slug"] = Str::slug($attributes['name']);

        if($request->status === "publish"){
            $attributes["status"] = true;
        }

        if($request->status === "draft"){
            $attributes["status"] = false;
        }


        if($request->file("image")){
            $imagePath = $request->file("image")->store("media", 'public');
            $attributes['image'] = $imagePath;
        }

        // dd($attributes);

        $course = Course::create($attributes);

        // create modules for courses
        if($request->filled('modules')){

            $request->validate([
                "modules" => "nullable|array",
                "modules.*.title" => "nullable|max:350",
                "modules.*.description" => "nullable",
                "modules.*.order" => ['nullable'],
                "modules.*.ect" => ['nullable']
            ]);

            // dd($request->modules);
    
            foreach($request->modules as $module){
                // Skip empty module (important fix)
                if(empty($module['title'])){
                    continue;
                }

                $course->module()->create([
                    "title" => $module['title'],
                    "description" => $module['description'],
                    "order" => $module['order'],
                    "ect" => $module['ect']
                ]);

                // dd($module);
            }

        }

        // entry routes
        if($request->filled('entry_routes')){

            $request->validate([
                "entry_routes" => "nullable|array",
                "entry_routes.*" => "nullable|max:500"
            ]);

            foreach($request->entry_routes as $entry_route){
                if(empty($entry_route)){
                    continue;
                }
                $course->entryRoute()->create([
                    "name" => $entry_route
                ]);
            }

        }

        // entry requirements
        if($request->filled('entry_req')){

            $request->validate([
                "entry_req" => "nullable|array",
                "entry_req.*" => "nullable|max:500"
            ]);

            foreach($request->entry_req as $entry_req){
                if(empty($entry_req)){
                    continue;
                }
                $course->entryRequirement()->create([
                    "name" => $entry_req
                ]);
            }

        }

        // program goals
        if($request->filled("program_goals")){

            $request->validate([
                "program_goals" => "nullable|array",
                "program_goals.*" => "nullable|max:500"
            ]);

            foreach($request->program_goals as $program_goal){
                if(empty($program_goal)){
                    continue;
                }
                $course->programGoal()->create([
                    "name" => $program_goal
                ]);
            }
        }

        // course objectives
        if($request->filled("program_objectives")){

            $request->validate([
                "program_objectives" => "nullable|array",
                "program_objectives.*" => "nullable|max:500"
            ]);

            foreach($request->program_objectives as $objective){
                if(empty($objective)){
                    continue;
                }
                $course->programObjective()->create([
                    "name" => $objective
                ]);
            }

        }

        // course outcome
        if($request->filled("program_outcomes")){


            $request->validate([
                "program_outcomes" => "nullable|array",
                "program_outcomes.*" => "nullable|max:500"
            ]);

            foreach($request->program_outcomes as $outcome){

                if(empty($outcome)){
                    continue;
                }

                $course->programOutcome()->create([
                    "name" => $outcome
                ]);
            }

        }

        // course accreditation
        if($request->filled("accreditations")){

            $request->validate([
                "accreditations" => "nullable",
                "accreditations.*" => "nullable"
            ]);

            foreach($request->accreditations as $accreditation){
                if(empty($accreditation)){
                    continue;
                }
                $course->accreditation()->attach($accreditation);
            }

        }

        return redirect("/admin/all-courses")->with('success', 'Course created!');
    }

    public function allCourseSuggest(Request $request){

        $courses = Course::where('status', true)->where('name' ,'like', '%' . $request->q . '%')->limit(5)->latest()->get(['name', 'slug', 'id']);

        return response()->json($courses);

    }

    public function allCourseSuggestAdmin(Request $request){

        $courses = Course::where('name' ,'like', '%' . $request->q . '%')->limit(5)->latest()->get(['name', 'slug', 'id']);

        return response()->json($courses);

    }

    public function searchCourses(Request $request){
        if(!$request->q){
            abort(404);
        }

        $query = $request->q;

        $courses = Course::with(['category'])->where('status', true)->where('name', 'like', '%'.$query.'%')->latest()->paginate(30);

        return view('pages.frontend.search-course', compact('courses', 'query'));
    }

    public function show(Course $course, String $slug){

        Gate::authorize('view', $course);

        return view("pages.frontend.course", compact('course'));
    }

    public function edit(Course $course){

        $universities = University::where("status", true)->get();
        $categories = Category::where("status", true)->get();
        $courseModes = CourseMode::where("status", true)->get();
        $accreditations = Accreditation::where("status", true)->get();

        return view("pages.admin.edit-course", compact('course', 'universities', 'categories', 'courseModes', 'accreditations'));

    }

    // update cover image
    public function updateImage(Course $course, Request $request){

        // delete existing image
        Storage::delete($course->image);

        $request->validate([
            "image" => "required"
        ]);

        $newImagePath = $request->file("image")->store('media', 'public');

        $course->update([
            "image" => $newImagePath
        ]);

        return back()->with('success', 'Image Updated Successfully');

    }

    public function update(Request $request, Course $course)
    {
        $attributes = $request->validate([
            "name" => ["required", "max:400"],
            "short_description" => ['nullable','max:500'],
            "introduction" => ['nullable'],
            "level" => ['nullable'],
            "duration" => ['nullable'],
            "intake" => ['nullable'],
            "awarded_by" => ['nullable','max:255'],
            "language" => ['nullable'],
            "category_id" => ['required'],
            "course_mode_id" => ['required'],
            "total_assignment" => ['nullable'],
            "unite_per_module" => ['nullable'],
            "credits" => ['nullable'],
            "capacity" => ['nullable'],
            "arp_ect" => ['nullable'],
            "total_unit" => ['nullable'],
            "total_ect" => ['nullable'],
            "university_id" => ['required'],
            "action_research_paper" => ['nullable'],
            "assign_details" => ['nullable'],
            "program_fee" => ['required'],
            "special_fee" => ['nullable'],
            "currency" => ['nullable'],
            "start_date" => ['nullable'],
            "end_date" => ["nullable"],
            "enroll_close" => ['nullable'],
            "timezone" => ['nullable'],
            "status" => ['required'],
            "scholarship" => ['nullable']
        ]);

        // slug
        $attributes['slug'] = Str::slug($attributes['name']);

        // status
        $attributes['status'] = $request->status === "publish";

        $course->update($attributes);

        /*
        |--------------------------------------------------------------------------
        | MODULES
        |--------------------------------------------------------------------------
        */
        $existingIds = $course->module()->pluck('id')->toArray();
        $incomingIds = [];

        if ($request->modules) {

            foreach ($request->modules as $module) {

                if (empty($module['title'])) continue;

                // UPDATE
                if (!empty($module['id'])) {

                    $incomingIds[] = $module['id'];

                    $course->module()->where('id', $module['id'])->update([
                        "title" => $module['title'],
                        "description" => $module['description'] ?? null,
                        "order" => $module['order'] ?? null,
                        "ect" => $module['ect'] ?? null
                    ]);
                }
                else {
                    // create
                    $new = $course->module()->create([
                        "title" => $module['title'],
                        "description" => $module['description'] ?? null,
                        "order" => $module['order'] ?? null,
                        "ect" => $module['ect'] ?? null,
                    ]);

                    $incomingIds[] = $new->id;
                }
            }
        }

        // DELETE
        $deleteIds = array_diff($existingIds, $incomingIds);
        if (!empty($deleteIds)) {
            $course->module()->whereIn('id', $deleteIds)->delete();
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPLE ARRAYS (RESET)
        |--------------------------------------------------------------------------
        */

        $course->entryRoute()->delete();
        foreach ($request->entry_routes ?? [] as $item) {
            if ($item) $course->entryRoute()->create(['name' => $item]);
        }

        $course->entryRequirement()->delete();
        foreach ($request->entry_req ?? [] as $item) {
            if ($item) $course->entryRequirement()->create(['name' => $item]);
        }

        $course->programGoal()->delete();
        foreach ($request->program_goals ?? [] as $item) {
            if ($item) $course->programGoal()->create(['name' => $item]);
        }

        $course->programObjective()->delete();
        foreach ($request->program_objectives ?? [] as $item) {
            if ($item) $course->programObjective()->create(['name' => $item]);
        }

        $course->programOutcome()->delete();
        foreach ($request->program_outcomes ?? [] as $item) {
            if ($item) $course->programOutcome()->create(['name' => $item]);
        }

        /*
        |--------------------------------------------------------------------------
        | MANY TO MANY
        |--------------------------------------------------------------------------
        */
        $course->accreditation()->sync($request->accreditations ?? []);

        return redirect("/admin/all-courses")->with('success', 'Course updated successfully!');
    }

    public function courseFeatureToggle(Course $course){

        if($course->featured){
            $course->update(["featured" => false]);
            $message = $course->name . " is removed featured";
        }else{
            $course->update(["featured" => true]);
            $message = $course->name . " is now featured";
        }

        return back()->with('success', $message);

    }

    public function destroy(Course $course){
        $course->delete();
        return back()->with('success', 'Course deleted');
    }

}
