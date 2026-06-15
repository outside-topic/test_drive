<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    
    public function showAll(){
        $contacts = Contact::latest()->paginate(30);
        return view('pages.admin.contact-list', compact('contacts'));
    }

    public function store(Request $request){

        $attributes = $request->validate([
            "name" => ['nullable', 'max:191'],
            "email" => ['required', 'max:191'],
            "message" => ['required'],
            "user_time" => ['nullable'],
            "user_timezone" => ['nullable']
        ]);

        $contact = Contact::create($attributes);

        Mail::to(config('mail.from.address'))->send(new ContactFormMail($contact));

        return back()->with('success', 'Form Submitted');

    }

    public function destroy(Contact $contact){
        $contact->delete();
        return back()->with('success', 'Contact Deleted');
    }

}
