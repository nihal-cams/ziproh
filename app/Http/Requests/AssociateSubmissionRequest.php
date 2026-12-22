<?php

namespace App\Http\Requests;

use App\Rules\RecruitmentDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssociateSubmissionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'submission_key' => ['required', 'uuid'],
            'submission_signature' => ['required', 'string', 'size:64'],
            'website_check' => ['prohibited'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'email:rfc'],
            'phone' => ['required', 'string', 'max:255', 'regex:/^[+()0-9][0-9\\s().+\\-]{6,39}$/'],
            'coverage' => ['required', 'string', 'max:255'],
            'background' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'string', 'max:255', Rule::in([
                'Less than 2 years',
                '2–5 years',
                '5–10 years',
                '10–15 years',
                'More than 15 years',
            ])],
            'registration' => ['required', 'string', 'max:255'],
            'regulated_experience' => ['required', 'string', 'max:255'],
            'specialisms' => ['required', 'string', 'max:255'],
            'mock_experience' => ['required', 'string', 'max:5000'],
            'dbs' => ['required', 'string', 'max:255', Rule::in([
                'Enhanced DBS – current',
                'Enhanced DBS – on the Update Service',
                'Basic DBS',
                'Application in progress',
                'No current DBS',
            ])],
            'right_to_work' => ['required', 'string', 'max:255', Rule::in(['Yes', 'No'])],
            'insurance' => ['nullable', 'string', 'max:255'],
            'availability' => ['required', 'string', 'max:255'],
            'expertise' => ['required', 'string', 'max:5000'],
            'linkedin' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'conflict' => ['required', 'accepted'],
            'consent' => ['required', 'accepted'],
            'cv' => ['bail', 'required', 'file', 'max:2048', new RecruitmentDocument(allowImages: true)],
            'supporting_documents' => ['nullable', 'array', 'list', 'max:5'],
            'supporting_documents.*' => ['bail', 'required', 'file', 'max:2048', new RecruitmentDocument(allowImages: true)],
        ];
    }
}
