<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'data_arrivo' => ['nullable', 'date'],
            'messaggio' => ['nullable', 'string'],
        ]);

        Mail::to($validated['email'])->send(new ContactFormMail($validated));

        return back()->with('success', 'Email inviata con successo! Ti risponderemo quanto prima');
    }
}
