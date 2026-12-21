<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommunitySubmissionRequest extends FormRequest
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
            'organisation' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'org_type' => ['required', 'string', 'max:255', Rule::in([
                'Care home',
                'Domiciliary care',
                'Supported living',
                'Nursing or clinical service',
                'Primary care',
                'Other health or social care provider',
                'Not a provider',
            ])],
            'interest' => ['required', 'string', 'max:255', Rule::in([
                'Sector insight',
                'Peer networking',
                'Practical resources',
                'Learning and development',
                'All of the above',
            ])],
            'consent' => ['required', 'accepted'],
        ];
    }
}
