<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    private const CASE_STUDIES = [
        'complex-care-growth',
        'cqc-registration',
        'inspection-readiness',
        'safeguarding-assurance',
        'service-turnaround',
    ];

    public function index(): View
    {
        return view('front.case-studies.index');
    }

    public function show(string $slug): View
    {
        abort_unless(in_array($slug, self::CASE_STUDIES, true), 404);

        return view('front.case-studies.' . $slug);
    }
}
