<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferPage;
use App\Models\PageSeo;
use App\Models\ServicePage;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServicePageController extends Controller
{
    protected function isOffer(): bool
    {
        return false;
    }

    protected function page(string $pageKey)
    {
        if ($this->isOffer()) {
            return OfferPage::where('page_key', 'the-ziproh-offer')->firstOrFail();
        }
        abort_unless(array_key_exists($pageKey, config('offer_services')), 404);

        return ServicePage::where('page_key', $pageKey)->firstOrFail();
    }

    protected function fields($page): array
    {
        $fields = [];
        foreach (array_diff($page->getFillable(), ['page_key', 'hero_image_path', 'is_published']) as $field) {
            $fields[$field] = [
                'label' => $field === 'hero_accessible_label' ? 'Background image accessible label' : str_replace(['Cta ', ' url'], ['CTA ', ' destination'], ucfirst(str_replace('_', ' ', $field))),
                'required' => $field !== 'hero_accessible_label',
                'type' => str_ends_with($field, '_url') ? 'url' : (str_contains($field, 'paragraph') || str_ends_with($field, '_description') ? 'textarea' : 'text'),
            ];
        }

        return $fields;
    }

    public function edit(string $pageKey = 'the-ziproh-offer')
    {
        $page = $this->page($pageKey)->load('seo');
        $fields = $this->fields($page);
        $offer = $this->isOffer();
        $directory = $offer ? 'offer' : config("offer_services.{$pageKey}.directory");

        return view('admin.services.page', compact('page', 'fields', 'offer', 'directory'));
    }

    public function update(Request $request, string $pageKey = 'the-ziproh-offer')
    {
        $page = $this->page($pageKey);
        $rules = OfferServiceValidation::seo() + [
            'hero_image' => OfferServiceValidation::image(1920, 480, 200),
            'is_published' => ['nullable', 'boolean'],
        ];
        foreach ($this->fields($page) as $field => $definition) {
            if ($field === 'enquiry_button_url') {
                continue;
            }
            $rules[$field] = $definition['type'] === 'url' ? OfferServiceValidation::destination() : [
                $definition['required'] ? 'required' : 'nullable', 'string',
                'max:'.($definition['type'] === 'textarea' ? 5000 : 255),
            ];
        }
        if (! $this->isOffer()) {
            $predefinedDestination = '/contact?enquiry='.$page->page_key;
            $rules['enquiry_destination'] = ['required', Rule::in([$predefinedDestination, 'other'])];
            $rules['enquiry_custom_url'] = array_merge(
                ['exclude_unless:enquiry_destination,other'],
                OfferServiceValidation::destination()
            );
        }
        $validated = $request->validate($rules, [
            'enquiry_destination.required' => 'Choose an enquiry button destination.',
            'enquiry_destination.in' => 'Choose the predefined contact destination or Other.',
            'enquiry_custom_url.required' => 'Enter a custom destination when Other is selected.',
        ], ['enquiry_custom_url' => 'custom enquiry destination']);
        if (! $this->isOffer()) {
            $validated['enquiry_button_url'] = $validated['enquiry_destination'] === 'other'
                ? $validated['enquiry_custom_url'] : $predefinedDestination;
        }
        $directory = $this->isOffer() ? 'offer' : config("offer_services.{$pageKey}.directory");
        OfferServiceUpload::save($directory, function ($replace) use ($request, $page, $validated) {
            $page = $page->newQuery()->whereKey($page->id)->lockForUpdate()->firstOrFail();
            $page->fill(collect($validated)->only(array_keys($this->fields($page)))->all());
            $page->is_published = $request->boolean('is_published');
            $replace($page, 'hero_image_path', $request->file('hero_image'));
            $page->save();
            $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
            $seo->fill(collect($validated)->only(['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description'])->all());
            $replace($seo, 'og_image_path', $request->file('og_image'), $request->boolean('remove_og_image'));
            $seo->save();
        });

        return back()->with('success', 'Page content and SEO updated.');
    }
}
