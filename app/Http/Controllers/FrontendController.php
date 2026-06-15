<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CommonBrochure;
use App\Models\Course;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    
    public function homepage(){
        $courses = Course::where('featured', true)->where('status', true)->latest()->get();
        $allCourses = Course::where("status", true)->latest()->get();
        return view('pages.frontend.index', compact(['courses', 'allCourses']));
    }

    public function about(){
        $commonBrochure = CommonBrochure::first();
        if(!$commonBrochure){
            $commonBrochure = null;
        }
        return view('pages.frontend.about', compact('commonBrochure'));
    }

    public function contact(){
        return view('pages.frontend.contact');
    }

    public function mba(){
        $courses = Course::whereHas('category', function($q){
            $q->where('name', 'mba');
        })->latest()->paginate(30)->withQueryString();
        return view('pages.frontend.mba', compact('courses'));
    }

    public function master(){
        $courses = Course::where('status', true)->whereHas('category', function($q){
            $q->where('name', 'masters');
        })->latest()->paginate(30)->withQueryString();
        return view('pages.frontend.master', compact('courses'));
    }

    public function doctorate(){
        return view('pages.frontend.doctorate');
    }

    public function eiu(){
        return view('pages.frontend.eiu');
    }

    public function courses(){
        $courses = Course::with(['category'])->where("status", true);


        if(request()->category){
            $category = request()->category;
            $courses->whereHas('category', function($q) use ($category){
                $q->where('name', $category);
            });
        }

        $courses = $courses->latest()->paginate(30)->withQueryString();

        $categories = Category::all();
        return view('pages.frontend.courses', compact('courses', 'categories'));
    }

    public function applicationForm(){
        $courses = Course::where('status', true)->get();
        return view('pages.frontend.application_form', compact('courses'));
    }

    public function privacyPolicy(){
        return view("pages.frontend.privacy-policy");
    }

    public function termsCondition(){
        return view("pages.frontend.terms-condition");
    }

    public function refundPolicy(){
        return view("pages.frontend.refund-policy");
    }

    public function assesmentDetails(){
        return view('pages.frontend.asesment-details');
    }

    public function partnerWithUs(){
        return view('pages.frontend.partner-us');
    }

    public function prospectiveAdReact(){
        return view('pages.frontend.prospective-admission-app-react');
    }

    public function prospectiveTuitionFees(){
        return view('pages.frontend.prospective-tuition-fees');
    }

    public function exStudnetGradeTranscript(){
        return view('pages.frontend.ex-grades-transcript');
    }

    public function exStudentServices(){
        return view('pages.frontend.ex-student-services');
    }

    public function exStudentSapStandards(){
        return view('pages.frontend.ex-sap-standard');
    }

}
