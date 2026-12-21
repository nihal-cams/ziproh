<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactSubmissionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'submission_key' => ['required', 'uuid'],
            'submission_signature' => ['required', 'string', 'size:64'],
            'website_check' => ['prohibited'],
            'cv' => ['prohibited'],
            'supporting_documents' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'email:rfc'],
            'phone' => ['required', 'string', 'max:255', 'regex:/^[+()0-9][0-9\\s().+\\-]{6,39}$/'],
            'organisation' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'org_type' => ['required', 'string', 'max:255'],
            'help_with' => ['required', 'string', 'max:255', Rule::in(array_merge(array_column(config('offer_services'), 'title'), [
                'Mock inspection or regulatory readiness',
                'Turnaround, recovery or enforcement support',
                'Registration and regulatory applications',
                'Complete provider management',
                'Something else',
            ]))],
            'message' => ['required', 'string', 'max:5000'],
            'contact_method' => ['required', 'string', 'max:255', Rule::in(['Email', 'Telephone'])],
            'consent' => ['required', 'accepted'],
        ];
    }
}
