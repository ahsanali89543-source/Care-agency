<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact()
    {
        return view('contact');
    }

    
    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                'regex:/^[\p{L}\p{M}\s\'-]+$/u',
            ],
            'email'   => 'required|email|max:160',
            'message' => 'required|string|max:3000',
        ], [
            'name.regex' => 'The name may only contain letters, spaces, hyphens and apostrophes.',
        ]);

        Contact::create($data);

        return redirect()
            ->route('contact')
            ->with('status', 'Thanks, your message has been sent.');
    }

}
