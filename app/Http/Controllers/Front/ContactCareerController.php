<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CareerVacancy;
use App\Models\ContactCareerPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactCareerController extends Controller
{
    public function show(Request $request, string $pageKey): View
    {
        $page = ContactCareerPage::where('page_key', $pageKey)->where('is_published', true)->with('seo')->firstOrFail();
        $copy = $page->copy;
        $seo = $page->seo;
        $items = $page->items()->where('is_enabled', true)->get();
        $details = $pageKey === 'contact' ? $page->details : null;
        $vacancies = $pageKey === 'careers' ? $page->vacancies()->where('is_enabled', true)->get() : collect();
        $roles = $pageKey === 'career-application'
            ? collect(config('career_roles'))->except('other')->values()
                ->merge(CareerVacancy::where('is_enabled', true)->orderBy('display_order')->pluck('title'))->unique()->values()
            : collect();
        $requestedRole = $request->query('role');
        $selectedRole = is_string($requestedRole) ? (config('career_roles')[$requestedRole] ?? $requestedRole) : '';
        $selectedRole = old('area', $selectedRole);
        $submissionKey = (string) Str::uuid();
        $submissionSignature = $page->submissionSignature($submissionKey, $request->session()->token());

        return view(config("contact_careers.$pageKey.view"), compact('page', 'copy', 'seo', 'items', 'details', 'roles', 'vacancies', 'submissionKey', 'submissionSignature', 'selectedRole'));
    }
}
