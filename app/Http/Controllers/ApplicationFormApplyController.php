<?php

namespace App\Http\Controllers;

use App\Exports\ApplicationExport;
use App\Mail\ApplicationConfrimationForUser;
use App\Mail\ApplicationFormAdminMail;
use App\Models\ApplicationFormApply;
use App\Models\Course;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Excel as MaatwebsiteExcel;
use Maatwebsite\Excel\Facades\Excel;

class ApplicationFormApplyController extends Controller
{

    public function showAll(){
        $applications = ApplicationFormApply::with(['course']);

        if(request()->start_date && request()->end_date){
            $applications->whereBetween('user_time', [
                request()->start_date . ' 00:00:00',
                request()->end_date . ' 23:59:59'
            ]);
        }

        if(request()->status === "processed"){
            $applications->where('status', true);
        }

        if(request()->status === "pending"){
            $applications->where("status", false);
        }

        $applications = $applications->latest()->paginate(30);


        return view('pages.admin.application-form-apply-list', compact('applications'));
    }

    public function store(Request $request)
    {
        // ✅ Validation
        $validated = $request->validate([
            'program' => ['required', 'string'],

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20'],
            "user_time" => ["nullable"],
            "user_timezone" => ["nullable"],

            'work_experience' => ['required', 'string', 'max:100'],
            'designation' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],

            // multiple checkbox
            'education' => ['required', 'array'],
            'education.*' => ['string']
        ]); 

        // ✅ Convert education array → JSON (or string)
        // $validated['education'] = json_encode($validated['education']);

        $validated["course_id"] = $validated['program'];

        $validated["user_time"] = Carbon::parse($request->user_time)->setTimezone($request->user_timezone)->format('Y-m-d H:i:s');

        // dd($validated);

        
        $applicatoinFormApply = ApplicationFormApply::create(Arr::except($validated, ['program']) );
        
        // dd(config('mail.from.address'));
        
        $courseName = Course::find($validated['course_id'], ['name']);
        

        Mail::to(config('mail.from.address'))->send(new ApplicationFormAdminMail($applicatoinFormApply));

        Mail::to($validated['email'])->send(new ApplicationConfrimationForUser($courseName, $validated['name']));

        // ✅ Redirect / Response
        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    public function details(ApplicationFormApply $applicationformapply){
        return view("pages.admin.application-form-apply-details", compact('applicationformapply'));
    }

    public function statusToggle(ApplicationFormApply $applicationformapply){

        if($applicationformapply->status){
            $applicationformapply->update(["status" => false]);
        }else{
            $applicationformapply->update(["status" => true]);
        }

        return back()->with("success", "Status changed");
    }

    public function saveNote(ApplicationFormApply $applicationformapply, Request $request){
        $request->validate(["note" => ['required']]);
        $applicationformapply->update(["note" => $request->note]);
        return back()->with('success', 'Note saved');
    }

    public function destroy(ApplicationFormApply $applicationformapply){
        $applicationformapply->delete();
        return back()->with('success', 'Deleted');
    }

    public function exportExcel(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new ApplicationExport($from, $to), 'application-form-apply-list.xlsx');
    }

    public function exportCsv(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new ApplicationExport($from, $to), 'application-form-apply-list.csv');
    }

    public function exportPdf(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new ApplicationExport($from, $to), 'application-form-apply-list.pdf', MaatwebsiteExcel::MPDF);
    }

}
