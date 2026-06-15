<?php

namespace App\Http\Controllers;

use App\Models\ApplicationFormApply;
use App\Models\RegistryFormData;
use App\Models\RequestInfoApplication;
use Illuminate\Http\Request;

class SearchMultiApplication extends Controller
{


    public function search(Request $request){

        $keyword = $request->q;

        // if(filter_var($keyword, FILTER_VALIDATE_EMAIL)){
        //     $field = "email";
        // }else{
        //     $field = "phone";
        // }

        $requestInfo = RequestInfoApplication::where("email", 'like', "%$keyword%")->orWhere("contact_no", "like", "%$keyword%")->get()->map(function($item){
            return [
                "type" => 'request-info-details',
                "id" => $item->id,
                "email" => $item->email,
                "phone" => $item->contact_no,
                "name" => $item->name,
                "created_at" => $item->created_at
            ];
        });

        $registryFormData = RegistryFormData::where('email', 'like', "%$keyword%")->get()->map(function($item){
            return [
                "type" => "registry-form-data",
                "id" => $item->id,
                "name" => $item->name,
                "email" => $item->email,
                "created_at" => $item->created_at
            ];
        });

        $applicationFormApply = ApplicationFormApply::where("email", "like", "%$keyword%")->orWhere("whatsapp", "like", "%$keyword%")->get()->map(function($item){
            return [
                "type" => "application-form-apply",
                "id" => $item->id,
                "name" => $item->name,
                "email" => $item->email,
                "phone" => $item->whatsapp,
                "created_at" => $item->created_at
            ];
        });

        $data = collect()->merge($requestInfo)->merge($registryFormData)->merge($applicationFormApply)->sortByDesc('created_at')->values();

        return response()->json($data);
    }

}
