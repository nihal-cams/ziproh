<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartnershipSubmissionRequest extends FormRequest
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
            'partnership_type' => ['required', 'string', 'max:255', Rule::in([
                'Complementary expertise',
                'Social-value initiative',
                'Strategic delivery partnership',
                'Something else',
            ])],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['required', 'accepted'],
        ];
    }
}
