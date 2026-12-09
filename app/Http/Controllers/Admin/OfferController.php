<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferPage;
use App\Models\PageSeo;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function edit(): View
    {
        $page = OfferPage::where('page_key', 'the-ziproh-offer')->with('seo')->firstOrFail();
        $groups = config('cms_forms.offer');

        return view('admin.offer.edit', compact('page', 'groups'));
    }

    public function update(Request $request): RedirectResponse
    {
        $page = OfferPage::where('page_key', 'the-ziproh-offer')->firstOrFail();
        $rules = OfferServiceValidation::page() + OfferServiceValidation::seo() + [
            'intro_heading' => ['required', 'string', 'max:255'],
            'intro_paragraph_1' => ['required', 'string', 'max:5000'],
            'intro_paragraph_2' => ['required', 'string', 'max:5000'],
            'hub_title' => ['required', 'string', 'max:255'],
            'hub_description' => ['required', 'string', 'max:255'],
            'connection_heading' => ['required', 'string', 'max:255'],
            'connection_paragraph' => ['required', 'string', 'max:5000'],
            'logic_heading' => ['required', 'string', 'max:255'],
            'logic_paragraph' => ['required', 'string', 'max:5000'],
        ];
        $validated = $request->validate($rules);
        $uploads = new OfferServiceUpload('offer');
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
