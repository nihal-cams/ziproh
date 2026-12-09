<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePage;
use App\Models\ServiceSection;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceSectionController extends Controller
{
    public function index(string $pageKey): View
    {
        $page = ServicePage::forPageKey($pageKey)->firstOrFail();

        return view('admin.services.sections', ['page' => $page, 'sections' => $page->sections()->withCount('items')->get()]);
    }

    public function edit(string $pageKey, ServiceSection $section): View
    {
        [$page, $definition] = $this->section($pageKey, $section);

        return view('admin.services.section-form', compact('page', 'section', 'definition'));
    }

    public function update(Request $request, string $pageKey, ServiceSection $section): RedirectResponse
    {
        [$page, $definition] = $this->section($pageKey, $section);
        $rules = [
            'heading' => [$definition['heading'] ? 'required' : 'prohibited', 'string', 'max:255'],
            'body_paragraphs' => [$definition['paragraphs'] ? 'required' : 'nullable', 'array', 'list', 'size:'.$definition['paragraphs']],
            'body_paragraphs.*' => ['required', 'string', 'max:5000'],
            'is_enabled' => ['nullable', 'boolean'],
        ];
        if ($definition['image']) {
            $rules['image'] = OfferServiceValidation::configuredImage($definition['image']);
            $rules['image_alt'] = ['required', 'string', 'max:255'];
        } else {
            $rules['image'] = ['prohibited'];
            $rules['image_alt'] = ['prohibited'];
        }
        $validated = $request->validate($rules);
        $uploads = new OfferServiceUpload(config("offer_services.{$pageKey}.directory"));
        try {
            DB::transaction(function () use ($request, $section, $validated, $page, $uploads) {
                ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
                $section->refresh();
                $section->fill(collect($validated)->only(['heading', 'body_paragraphs', 'image_alt'])->all());
                $section->is_enabled = $request->boolean('is_enabled');
                $uploads->replace($section, 'image_path', $request->file('image'));
                $section->save();
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();

        return to_route('admin.services.sections.index', $pageKey)->with('success', 'Section updated.');
    }

    private function section(string $pageKey, ServiceSection $section): array
    {
        $page = ServicePage::forPageKey($pageKey)->firstOrFail();
        abort_unless($section->service_page_id === $page->id, 404);
        $definition = config("offer_services.{$pageKey}.sections.{$section->section_key}");
        abort_unless($definition, 404);

        return [$page, $definition];
    }
}
