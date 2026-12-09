<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Models\ServicePage;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServicePageController extends Controller
{
    public function edit(string $pageKey): View
    {
        $page = ServicePage::forPageKey($pageKey)->with('seo')->firstOrFail();
        $groups = config('cms_forms.service');

        return view('admin.services.page', compact('page', 'groups'));
    }

    public function update(Request $request, string $pageKey): RedirectResponse
    {
        $page = ServicePage::forPageKey($pageKey)->firstOrFail();
        $rules = OfferServiceValidation::page() + OfferServiceValidation::seo() + [
            'enquiry_button_text' => ['required', 'string', 'max:255'],
            'enquiry_destination' => ['required', Rule::in(['/contact?enquiry='.$pageKey, 'other'])],
            'enquiry_custom_url' => array_merge(['exclude_unless:enquiry_destination,other'], OfferServiceValidation::destination()),
        ];
        $validated = $request->validate($rules, [
            'enquiry_destination.required' => 'Choose an enquiry button destination.',
            'enquiry_destination.in' => 'Choose the predefined contact destination or Other.',
            'enquiry_custom_url.required' => 'Enter a custom destination when Other is selected.',
        ], ['enquiry_custom_url' => 'custom enquiry destination']);
        $validated['enquiry_button_url'] = $validated['enquiry_destination'] === 'other'
            ? $validated['enquiry_custom_url'] : '/contact?enquiry='.$pageKey;
        $uploads = new OfferServiceUpload(config("offer_services.{$pageKey}.directory"));
        try {
            DB::transaction(function () use ($request, $page, $validated, $uploads) {
                $page->newQuery()->whereKey($page->id)->lockForUpdate()->firstOrFail();
                $page->refresh();
                $page->fill(Arr::except($validated, array_merge(array_keys(OfferServiceValidation::seo()), [
                    'hero_image', 'enquiry_destination', 'enquiry_custom_url',
                ])));
                $page->is_published = $request->boolean('is_published');
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'));
                $page->save();

                $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
                $seo->fill(Arr::only($validated, OfferServiceValidation::SEO_TEXT_FIELDS));
                $uploads->replace($seo, 'og_image_path', $request->file('og_image'), $request->boolean('remove_og_image'));
                $seo->save();
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();

        return back()->with('success', 'Page content and SEO updated.');
    }
}
