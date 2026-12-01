<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class InsightsController extends Controller
{
    private const INSIGHTS = [
        'ai-care-notes',
        'blank-medicines-entries',
        'care-plan-first-visit',
        'cqc-next-inspection-framework',
        'digital-oversight',
        'governance-that-enables-care',
        'leading-improvement-that-lasts',
        'learning-from-practice',
        'missed-call-7am',
        'paper-to-digital-care-records',
        'preparing-for-inspection',
        'state-of-care-governance-meeting',
        'workforce-confidence-and-competence',
    ];

    public function index(): View
    {
        return view('front.insights.index');
    }

    public function show(string $slug): View
    {
        abort_unless(in_array($slug, self::INSIGHTS, true), 404);

        return view('front.insights.' . $slug);
    }
}
