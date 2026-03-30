<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Here you can send email or save to database
        // For now, we'll just return a success message

        // You can uncomment this to send email
        /*
        Mail::send('emails.contact', $validated, function($mail) use ($validated) {
            $mail->to('info@mystore.com')
                 ->subject('New Contact Message: ' . $validated['subject'])
                 ->from($validated['email'], $validated['name']);
        });
        */

        return redirect()->back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
}
