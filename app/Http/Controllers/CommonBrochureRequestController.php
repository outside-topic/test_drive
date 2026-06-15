<?php

namespace App\Http\Controllers;

use App\Mail\RequestBrochureMail;
use App\Models\CommonBrochureRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CommonBrochureRequestController extends Controller
{
    
    public function submitForm(Request $request){
        $request->validate([
           "email" => "required|email",
           "name" => 'required',
           "contact" => 'required',
           "country" => 'required'          
        ]);

        $token = Str::random(64);

        $brochureRequest = CommonBrochureRequest::create([
            "name" => $request->name,
            "email" => $request->email,
            "contact" => $request->contact,
            "download_token" => $token,
            "expires_at" => Carbon::now()->addDay()
        ]);

        
        // Mail::to(config('mail.from.address'))->send(new RequestBrochureMail($brochureRequest, $request->country));
        // dd($brochureRequest);

        try {
            Mail::to(config('mail.from.address'))->send(new RequestBrochureMail($brochureRequest, $request->country));
        } catch (\Exception $e) {
            dd($e->getMessage()); // See the real error
        }

        return redirect("/request-common-brochure/link/".$token);
    }

    public function showDownloadPage($token){
        $request = CommonBrochureRequest::where('download_token', $token)->firstOrFail();

        if($this->isExpired($request)){
            abort(403, 'Download Link expired');
        }

        return view('pages.frontend.request-common-brochure-download', compact('request'));
    }

    private function isExpired($request)
    {
        return $request->expires_at && now()->gt($request->expires_at);
    }

}
