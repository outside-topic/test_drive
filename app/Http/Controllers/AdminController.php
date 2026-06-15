<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseMode;
use App\Models\RequestInfoApplication;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    public function login(){
        return view('pages.admin.login');
    }

    public function dashboard(){
        return view('pages.admin.index');
    }

    public function accreditationlist(){
        $accreditations = Accreditation::all();
        return view('pages.admin.accreditation-list', compact('accreditations'));
    }

    public function addaccreditation(){
        return view('pages.admin.add-accreditation');
    }

    // add admin user
    public function addAdminUser(){
        return view('pages.admin.add-admin-user');
    }

    public function allCategories(){
        $categories = Category::all();
        return view('pages.admin.all-categories', compact('categories'));
    }

    public function addCourse(){
        $universities = University::where("status", true)->get();
        $categories = Category::where("status", true)->get();
        $courseModes = CourseMode::where("status", true)->get();
        $accreditations = Accreditation::where("status", true)->get();
        return view('pages.admin.add-course', compact('universities', 'categories', 'courseModes', 'accreditations'));
    }

    // all admin users
    public function adminUsers(){
        $users = User::where('role', 'admin')->get();
        // dd($users);
        return view('pages.admin.admin-users', compact('users'));
    }

    public function allCourses(){

        $courses = Course::with(["category", "university"])->latest()->paginate(5);

        return view('pages.admin.all-courses', compact('courses'));
    }

    public function applications(Request $request){
        $requestInfoApplications = RequestInfoApplication::with(['course']);

        if($request->start_date && $request->end_date){
            $requestInfoApplications->whereBetween('user_time', [
                $request->start_date  . ' 00:00:00',
                $request->end_date  . ' 23:59:59'
            ]);
        }

        if($request->status === "processed"){
            $requestInfoApplications->where("status", true);
        }

        if($request->status === "pending"){
            $requestInfoApplications->where("status", false);
        }

        $requestInfoApplications = $requestInfoApplications->latest()->paginate(30)->withQueryString();

        return view('pages.admin.request-info-applications', compact('requestInfoApplications'));
    }

    public function courseMode(){
        $courseModes = CourseMode::all();
        return view('pages.admin.course-mode', compact('courseModes'));
    }

    public function universities(){
        $universities = University::all();
        return view('pages.admin.university-list', compact('universities'));
    }

}
