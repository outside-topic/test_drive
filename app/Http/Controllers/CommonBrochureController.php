<?php

namespace App\Http\Controllers;

use App\Models\CommonBrochure;
use App\Models\CommonBrochureRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CommonBrochureController extends Controller
{
    
    public function allBrochure(){
        $brochures = CommonBrochure::latest()->first();
        return view('pages.admin.common-brochures', compact('brochures'));
    }


    public function store(Request $request){

        $attributes = $request->validate([
            "brochure_src" => ["required", "mimes:pdf", "max:3000"],
            "use_for" => ['required', 'max:191']
        ]);

        $path = $request->file('brochure_src')->store('brochure', 'private');

        $attributes['brochure_src'] = $path;

        CommonBrochure::create($attributes);

        return back()->with('success', 'Brochure uploaded');
    }

    public function preview(CommonBrochure $commonbrochure){

        if(!$commonbrochure){
            abort(404, 'Not found');
        }

        $path = $commonbrochure->brochure_src;

        if(!Storage::disk('private')->exists($path)){
            abort(404, 'Not found');
        }

        // return Storage::disk('private')->download($path);

        return response()->file(
            storage_path('app/private/'.$path)
        );

    }

    public function download($token){

        $request = CommonBrochureRequest::where('download_token', $token)->first();

        // dd($request->is_downloaded);

        if($request->is_downloaded){
            abort(403, 'Already Downloaded');
        }

        if($request->expires_at && now()->gt($request->expires_at)){
            abort(403, 'Link Expired');
        }

        $request->update([
            "is_downloaded" => true,
            "downloaded_at" => now()
        ]);

        $brochure = CommonBrochure::latest()->first();

        return response()->download(
            storage_path('app/private/'.$brochure->brochure_src)
        );

    }



}
