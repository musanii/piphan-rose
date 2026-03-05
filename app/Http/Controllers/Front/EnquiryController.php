<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:80',
            'last_name'    => 'required|string|max:80',
            'email'        => 'required|email|max:200',
            'phone'        => 'nullable|string|max:30',
            'enquiry_type' => 'required|string|max:60',
            'message'      => 'required|string|max:3000',
        ]);

        Enquiry::create($validated);

        // Optional: send notification email to admissions team
        // Mail::to('admissions@piphanrose.edu.ke')->send(new EnquiryReceived($enquiry));

        return redirect()
            ->back()
            ->with('success', 'Thank you for your enquiry! We will respond within one business day.');
    }
}
