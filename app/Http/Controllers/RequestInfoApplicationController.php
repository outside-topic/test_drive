<?php

namespace App\Http\Controllers;

use App\Exports\RequestInfoApplicationExport;
use App\Mail\RequestInfoMailAdmin;
use App\Mail\RequestInfoMailConfirmation;
use App\Models\Course;
use App\Models\RequestInfoApplication;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Excel as MaatwebsiteExcel;
use Maatwebsite\Excel\Facades\Excel;

class RequestInfoApplicationController extends Controller
{

    public function store(Course $course, Request $request) {
    
        // dd($request);

        $attributes = $request->validate([
            "name" => ["required"],
            "email" => ["required"],
            "user_timezone" => ["required"],
            "user_time" => ["required"],
            "contact_no" => ["required"],
            "country" => ["required"],
            "designation" => ["nullable"],
            "organization" => ["nullable"]
        ]);

        $attributes["user_time"] = Carbon::parse($request->user_time)->setTimezone($request->user_timezone)->format('Y-m-d H:i:s');

        $requestInfo = $course->requestInfoApplication()->create($attributes);

        Mail::to(config('mail.from.address'))->send(new RequestInfoMailAdmin($requestInfo));

        Mail::to($attributes["email"])->send(new RequestInfoMailConfirmation($course->name, $attributes['name']));

        return back()->with("success", "Application Submitted.");

    }

    public function details(RequestInfoApplication $requestinfoapplication){
        return view('pages.admin.request-info-applications-details', compact('requestinfoapplication'));
    }

    public function statusChangeToggle(RequestInfoApplication $requestinfoapplication){

        if($requestinfoapplication->status){
            $requestinfoapplication->update([
                "status" => false
            ]);
            $message = " $requestinfoapplication->name is marked pending ";
        }else{
           $requestinfoapplication->update([
                "status" => true
            ]);
            $message = " $requestinfoapplication->name is marked Done ";
        }

        return back()->with('success', $message);
    }

    public function saveNote(RequestInfoApplication $requestinfoapplication, Request $request){

        $request->validate(['note' => 'required']);

        $requestinfoapplication->update([
            "note" => $request->note
        ]);

        return back()->with('success', 'Note saved');

    }

    public function destroy(RequestInfoApplication $requestinfoapplication){
        $requestinfoapplication->delete();
        return back()->with("success", 'Application deleted');
    }

    public function exportExcel(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RequestInfoApplicationExport($from, $to), 'requestinfo.xlsx');
    }

    public function exportCsv(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RequestInfoApplicationExport($from, $to), 'requestinfo.csv');
    }

    public function exportPdf(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RequestInfoApplicationExport($from, $to), 'requestinfo.pdf', MaatwebsiteExcel::MPDF);
    }

}
