<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Store a new customer enquiry from the Contact Us page.
     */
    public function store(Request $request): RedirectResponse
    {
        $serviceTitles = collect(PageController::businessData()['services'])
            ->pluck('title')
            ->push('General Enquiry')
            ->all();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone_number' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'pet_name' => ['nullable', 'string', 'max:100'],
            'service_interested_in' => ['required', 'string', Rule::in($serviceTitles)],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'customer_name.required' => 'Please enter your name.',
            'phone_number.required' => 'Please enter your phone number so we can reach you.',
            'phone_number.regex' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email address.',
            'service_interested_in.required' => 'Please select the service you are interested in.',
            'message.required' => 'Please share a brief message about your pet or enquiry.',
        ]);

        Enquiry::create($validated);

        return redirect()
            ->route('contact', ['#enquiry-form'])
            ->with('success', "Thank you, {$validated['customer_name']}! Your enquiry has been received. Our team at PUPPY'S WORLD will reach out to you shortly.");
    }
}
