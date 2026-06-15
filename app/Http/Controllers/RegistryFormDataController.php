<?php

namespace App\Http\Controllers;

use App\Exports\RegistryFormDataExport;
use App\Mail\RegistrationApplyFormConfirm;
use App\Mail\RegistryFormAlertAdmin;
use App\Models\RegistryFormData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Excel as MaatwebsiteExcel;
use Maatwebsite\Excel\Facades\Excel;

class RegistryFormDataController extends Controller
{
    
    public function store(Request $request){
        $attributes = $request->validate([
            "name" => ['required', 'max:255'],
            "email" => ['required', 'max:255'],
            "course_id" => ['required'],
            "message" => ['required'],
            "user_time" => ['nullable'],
            "user_timezone" => ['nullable']
        ]);

        $registryformdata = RegistryFormData::create($attributes);

        Mail::to(config('mail.from.address'))->send(new RegistryFormAlertAdmin($registryformdata));

        Mail::to($attributes['email'])->send(new RegistrationApplyFormConfirm());

        return back()->with('success', 'Form Submitted');
    }

    public function allFormDataList(){
        $registformalldata = new RegistryFormData();

        if(request()->start_date && request()->end_date){
            $registformalldata = $registformalldata->with(['course'])->whereBetween('user_time', [
               request()->start_date . ' 00:00:00',
               request()->end_date . ' 23:59:59' 
            ]);
        }

        if(request()->status === "pending"){
            $registformalldata = $registformalldata->where("status", false);
        }

        if(request()->status === "processed"){
            $registformalldata = $registformalldata->where("status", true);
        }

        $registformalldata = $registformalldata->latest()->paginate(30);

        return view('pages.admin.registry-form-data-list', compact("registformalldata"));
    }

    public function formDataDetails(RegistryFormData $registryformdata){
        return view('pages.admin.registry-form-details', compact('registryformdata'));
    }

    public function statusToggle(RegistryFormData $registryformdata){
        if($registryformdata->status){
            $registryformdata->update(["status" => false]);
        }else{
            $registryformdata->update(["status" => true]);
        }

        return back()->with('success', 'Status changed');
    }

    public function saveNote(RegistryFormData $registryformdata, Request $request){
        $request->validate(['note' => 'required']);

        $registryformdata->update(["note" => $request->note]);

        return back()->with('success', 'Note save');
    }

    public function destroy(RegistryFormData $registryformdata){
        $registryformdata->delete();

        return back()->with('success', 'Item deleted');
    }


    public function exportExcel(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RegistryFormDataExport($from, $to), 'registry-form-data.xlsx');
    }

    public function exportCsv(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RegistryFormDataExport($from, $to), 'registry-form-data.csv');
    }

    public function exportPdf(Request $request){
        $from = $request->start_date ? $request->start_date :"";
        $to = $request->end_date ? $request->end_date :"";
        // dd($to);
        return Excel::download(new RegistryFormDataExport($from, $to), 'registry-form-data.pdf', MaatwebsiteExcel::MPDF);
    }

    // 

}
