<?php

namespace App\Http\Controllers;

use App\Models\StaffRequest;
use Illuminate\Http\Request;

class StaffRequestController extends Controller
{
    public function requestStaff()
    {
        return view('request-staff');
    }

    public function storeStaffRequest(Request $request)
    {
        $data = $request->validate([
            'organisation' => 'required|string|max:160',
            'contact_name' => 'required|string|max:120',
            'phone'        => 'required|string|max:30',
            'email'        => 'required|email|max:160',
            'service_type' => 'required|string|max:80',
            'location'     => 'required|string|max:160',
            'details'      => 'required|string|max:3000',
        ]);

        StaffRequest::create($data);

        return redirect()
            ->route('request-staff')
            ->with('status', 'Thanks, we have your request and will reply within one working day.');
    }
}
