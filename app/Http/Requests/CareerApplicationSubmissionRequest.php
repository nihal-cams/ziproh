<?php

namespace App\Http\Requests;

use App\Models\CareerVacancy;
use App\Rules\RecruitmentDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CareerApplicationSubmissionRequest extends FormRequest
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
            'town' => ['required', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:255', Rule::in(array_merge(
                array_values(config('career_roles')),
                CareerVacancy::where('is_enabled', true)->pluck('title')->all()
            ))],
            'employer' => ['nullable', 'string', 'max:255'],
            'right_to_work' => ['required', 'string', 'max:255', Rule::in(['Yes', 'No'])],
            'registration' => ['nullable', 'string', 'max:255'],
            'motivation' => ['required', 'string', 'max:5000'],
            'linkedin' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'consent' => ['required', 'accepted'],
            'cv' => ['bail', 'required', 'file', 'max:2048', new RecruitmentDocument(allowImages: true)],
            'supporting_documents' => ['nullable', 'array', 'list', 'max:5'],
            'supporting_documents.*' => ['bail', 'required', 'file', 'max:2048', new RecruitmentDocument(allowImages: true)],
        ];
    }
}
