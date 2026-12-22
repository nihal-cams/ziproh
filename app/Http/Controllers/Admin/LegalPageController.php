<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Support\LegalPageContent;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LegalPageController extends Controller
{
    public function edit(string $legalPageKey): View
    {
        $page = LegalPage::where('page_key', $legalPageKey)->with('seo')->firstOrFail();

        return view('admin.legal.edit', compact('page'));
    }

    public function update(Request $request, string $legalPageKey): RedirectResponse
    {
        $page = LegalPage::where('page_key', $legalPageKey)->firstOrFail();
        $data = $request->validate(OfferServiceValidation::page() + OfferServiceValidation::seo() + [
            'last_updated_on' => ['required', 'date_format:Y-m-d'],
            'body' => ['required', 'string', 'max:200000'],
        ], [], ['body' => 'policy content', 'last_updated_on' => 'last updated date']);
        $data['body'] = LegalPageContent::clean($data['body']);
        $text = html_entity_decode(strip_tags($data['body']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (preg_replace('/[\s\x{00A0}\x{200B}]+/u', '', $text) === '') {
            throw ValidationException::withMessages(['body' => 'Enter policy content before saving.']);
        }

        $uploads = new OfferServiceUpload('legal/'.$legalPageKey);
        try {
            DB::transaction(function () use ($request, $page, $data, $uploads) {
                $page->newQuery()->whereKey($page->id)->lockForUpdate()->firstOrFail();
                $page->refresh();
                $page->fill(Arr::only($data, [
                    'hero_title', 'hero_accessible_label', 'last_updated_on', 'body',
                    'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url',
                ]));
                $page->is_published = $request->boolean('is_published');
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'));
                $page->save();

                $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
                $seo->fill(Arr::only($data, OfferServiceValidation::SEO_TEXT_FIELDS));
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
