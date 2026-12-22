<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation as Rules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContactCareerPageController extends Controller
{
    public function edit(string $pageKey): View
    {
        $page = ContactCareerPage::where('page_key', $pageKey)->with(['seo', 'details'])->firstOrFail();
        $definition = config("contact_careers.$pageKey");

        return view('admin.contact.editor', compact('page', 'definition'));
    }

    public function update(Request $request, string $pageKey): RedirectResponse
    {
        $page = ContactCareerPage::where('page_key', $pageKey)->firstOrFail();
        $rules = [
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'hero_image' => Rules::configuredImage('hero'),
            'is_published' => ['required', 'boolean'],
            'copy' => ['required', 'array:'.implode(',', array_keys($page->copy))],
        ] + Rules::seo();
        foreach (array_keys($page->copy) as $field) {
            $rules['copy.'.$field] = $field === 'cta_url' ? Rules::destination() : ['required', 'string', 'max:5000'];
        }
        if ($pageKey === 'contact') {
            $rules += [
                'address' => ['required', 'string', 'max:1000'], 'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'regex:/^[+()\d][\d\s().-]{6,39}$/'], 'vat_number' => ['required', 'string', 'max:50'],
            ];
        }
        $data = $request->validate($rules);
        $uploads = new OfferServiceUpload('contact-careers');
        try {
            DB::transaction(function () use ($request, $page, $data, $uploads) {
                $page = ContactCareerPage::whereKey($page)->lockForUpdate()->firstOrFail();
                $page->fill(Arr::only($data, ['hero_title', 'hero_accessible_label', 'is_published', 'copy']));
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'));
                $page->save();
                if ($page->page_key === 'contact') {
                    $page->details()->update(Arr::only($data, ['address', 'email', 'phone', 'vat_number']));
                }
                $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
                $seo->fill(Arr::only($data, Rules::SEO_TEXT_FIELDS));
                $uploads->replace($seo, 'og_image_path', $request->file('og_image'), $request->boolean('remove_og_image'));
                $seo->save();
            });
        } catch (\Throwable $e) {
            $uploads->rollback();
            throw $e;
        }
        $uploads->commit();
        if ($pageKey === 'contact') {
            DB::afterCommit(fn () => app(\App\Support\WebsiteSettings::class)->forget());
        }

        return back()->with('success', 'Page saved.');
    }
}
