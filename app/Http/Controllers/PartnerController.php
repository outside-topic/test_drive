<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationForPartner;
use App\Mail\PartnerApplicationFormConfirmation;
use App\Models\PartnerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PartnerController extends Controller
{
    

    public function applicationList(){

       $partnerApplicationList = PartnerApplication::latest()->paginate(50);

        return view('pages.admin.partner-application-list', compact('partnerApplicationList'));

    }

    public function partnerApplicationDetails(PartnerApplication $partnerapplication){
    
        return view('pages.admin.partner-application-details', compact('partnerapplication'));

    }

    public function applyForParnter(Request $request){

        $validated = $request->validate([
            "fullname" => ['required'],
            "email" => ['required'],
            "phone" => ['required'],
            "country" => ['required'],
            "organization" => ['required'],
            "business_type" => ['required'],
            "address" => ['required'],
            "website" => ['required'],
            "partnership_reason" => ['required']
        ]);

        PartnerApplication::create($validated);

        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ApplicationForPartner($validated));

        Mail::to($validated['email'])->send(new PartnerApplicationFormConfirmation($validated));

        return back()->with('success', 'Form Submitted successfully');

    }

    public function destroy(PartnerApplication $partnerapplication){
        $partnerapplication->delete();

        return back()->with('success', 'Partner Application Deleted');
    }
    

}
