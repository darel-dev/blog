<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactStoreRequest;
use App\Models\ContactMessage;
use App\Notifications\ContactFormConfirmation;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact');
    }

    public function store(ContactStoreRequest $request)
    {
        $data = $request->validated();
        
        ContactMessage::create($data);

        // Send confirmation email to the submitter
        Notification::route('mail', $data['email'])->notify(new ContactFormConfirmation($data));

        return back()->with('success', 'Your message has been sent successfully. We will contact you soon!');
    }
}