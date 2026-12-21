<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerVacancy extends Model
{
    protected $table = 'career_vacancies';

    protected $attributes = [
        'description_heading' => 'Job description',
        'responsibilities_heading' => 'Key responsibilities',
        'qualifications_heading' => 'Required qualifications and experience',
        'information_heading' => 'Additional information',
        'apply_button' => 'Apply Now',
        'apply_button_url' => '/career-application?role=other',
    ];

    protected $fillable = [
        'title',
        'reference',
        'organisation',
        'location',
        'employment_type',
        'salary',
        'description_heading',
        'responsibilities_heading',
        'qualifications_heading',
        'information_heading',
        'apply_button',
        'apply_button_url',

        'description',
        'responsibilities',
        'qualifications',
        'additional_information',
        'display_order',
        'is_enabled',
    ];
}
