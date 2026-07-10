<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        Mail::to('hassan126saif@gmail.com')->send(new ContactFormMail($validated));

        return response()->json(['message' => 'Your message has been sent! I\'ll get back to you soon.']);
    }
}