<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function apply()
    {
        return view('apply');
    }

    // Validation only for now. Saving to the database and emailing comes next.

    public function storeApplication(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\p{M}\s\'-]+$/u'],
            'phone'    => 'required|string|max:30',
            'email'    => 'required|email|max:160',
            'role'     => 'required|string|max:80',
            'postcode' => 'nullable|string|max:12',
            'cv'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'message'  => 'nullable|string|max:2000',
            'consent'  => 'accepted',
        ], [
            'name.regex' => 'The full name may only contain letters, spaces, hyphens and apostrophes.',
        ]);

        if ($request->hasFile('cv')) {
            $data['cv_path'] = $request->file('cv')->store('cvs', 'local');
        }

        Application::create($data);

        return redirect()
            ->route('apply')
            ->with('status', 'Thanks, we have your application and will call you within one working day.');
    }
}
