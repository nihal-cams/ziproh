<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePage;
use App\Models\ServiceSection;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceSectionController extends Controller
{
    public static function page(string $pageKey): ServicePage
    {
        abort_unless(array_key_exists($pageKey, config('offer_services')), 404);

        return ServicePage::where('page_key', $pageKey)->firstOrFail();
    }

    public static function section(string $pageKey, ServiceSection $section): array
    {
        $page = self::page($pageKey);
        abort_unless($section->service_page_id === $page->id, 404);
        $definition = config("offer_services.{$pageKey}.sections.{$section->section_key}");
        abort_unless($definition, 404);

        return [$page, $definition];
    }

    public function index(string $pageKey)
    {
        $page = self::page($pageKey);

        return view('admin.services.sections', ['page' => $page, 'sections' => $page->sections()->withCount('items')->get()]);
    }

    public function edit(string $pageKey, ServiceSection $section)
    {
        [$page, $definition] = self::section($pageKey, $section);

        return view('admin.services.section-form', compact('page', 'section', 'definition'));
    }

    public function update(Request $request, string $pageKey, ServiceSection $section)
    {
        [$page, $definition] = self::section($pageKey, $section);
        $rules = [
            'heading' => [$definition['heading'] ? 'required' : 'prohibited', 'string', 'max:255'],
            'body_paragraphs' => [$definition['paragraphs'] ? 'required' : 'nullable', 'array', 'list', 'size:'.$definition['paragraphs']],
            'body_paragraphs.*' => ['required', 'string', 'max:5000'],
            'is_enabled' => ['nullable', 'boolean'],
        ];
        if ($definition['image']) {
            [$width, $height, $size] = $definition['image'];
            $rules['image'] = OfferServiceValidation::image($width, $height, $size);
            if ($pageKey === 'digital-transformation') {
                $rules['image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.$size,
                    Rule::dimensions()->ratio($width / $height)];
            }
            $rules['image_alt'] = ['required', 'string', 'max:255'];
        } else {
            $rules['image'] = ['prohibited'];
            $rules['image_alt'] = ['prohibited'];
        }
        $validated = $request->validate($rules);
        OfferServiceUpload::save(config("offer_services.{$pageKey}.directory"), function ($replace) use ($request, $section, $validated, $page) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            $section->refresh();
            $section->fill(collect($validated)->only(['heading', 'body_paragraphs', 'image_alt'])->all());
            $section->is_enabled = $request->boolean('is_enabled');
            $replace($section, 'image_path', $request->file('image'));
            $section->save();
        });

        return to_route('admin.services.sections.index', $pageKey)->with('success', 'Section updated.');
    }
}
