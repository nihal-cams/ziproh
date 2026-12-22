<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdditionalPage;
use App\Models\PageSeo;
use App\Rules\AdditionalPageSlug;
use App\Support\CmsOrder;
use App\Support\LegalPageContent;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AdditionalPageController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            return $dataTables->eloquent(AdditionalPage::query())
                ->addColumn('status', fn (AdditionalPage $page) => view('admin.additional-pages.status', compact('page'))->render())
                ->addColumn('actions', fn (AdditionalPage $page) => view('admin.additional-pages.actions', compact('page'))->render())
                ->addColumn('public_url', fn (AdditionalPage $page) => route('additional-pages.show', $page->slug))
                ->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.additional-pages.index');
    }

    public function create(): View
    {
        $page = new AdditionalPage([
            'display_order' => AdditionalPage::count() + 1, 'is_published' => false,
            'cta_button_text' => 'Contact ZIPROH', 'cta_button_url' => '/contact',
        ]);

        return view('admin.additional-pages.form', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new AdditionalPage);

        return to_route('admin.additional-pages.index')->with('success', 'Additional page added.');
    }

    public function edit(AdditionalPage $page): View
    {
        $page->load('seo');

        return view('admin.additional-pages.form', compact('page'));
    }

    public function update(Request $request, AdditionalPage $page): RedirectResponse
    {
        $this->save($request, $page);

        return to_route('admin.additional-pages.index')->with('success', 'Additional page updated.');
    }

    public function toggle(AdditionalPage $page): JsonResponse
    {
        DB::transaction(function () use ($page) {
            $page->newQuery()->whereKey($page->id)->lockForUpdate()->firstOrFail();
            $page->refresh();
            if (! $page->is_published && AdditionalPageSlug::isReserved($page->slug)) {
                throw ValidationException::withMessages(['slug' => 'This URL is now reserved. Edit the slug before enabling this page.']);
            }
            $page->update(['is_published' => ! $page->is_published]);
        });

        return response()->json(['message' => $page->is_published ? 'Page enabled.' : 'Page disabled.', 'is_enabled' => $page->is_published]);
    }

    public function destroy(AdditionalPage $page): JsonResponse
    {
        $paths = DB::transaction(function () use ($page) {
            AdditionalPage::orderBy('id')->lockForUpdate()->get();
            $page->refresh();
            $seo = $page->seo;
            $paths = [$page->hero_image_path, $seo?->og_image_path];
            $seo?->delete();
            $page->delete();
            CmsOrder::normalize(AdditionalPage::query());

            return $paths;
        });
        foreach ($paths as $path) {
            OfferServiceUpload::delete($path, 'additional-pages');
        }

        return response()->json(['message' => 'Additional page deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array', 'min:1', 'max:999'],
            'order.*' => ['required', 'integer', 'distinct'],
        ]);
        DB::transaction(function () use ($data) {
            AdditionalPage::orderBy('id')->lockForUpdate()->get();
            CmsOrder::reorder(AdditionalPage::query(), $data['order']);
        });

        return response()->json(['message' => 'Page order updated.']);
    }

    private function save(Request $request, AdditionalPage $page): void
    {
        $data = $request->validate(OfferServiceValidation::page() + OfferServiceValidation::seo() + [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('additional_pages')->ignore($page->id), new AdditionalPageSlug],
            'body' => ['required', 'string', 'max:200000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
        ], [], ['body' => 'page content']);
        $data['body'] = LegalPageContent::clean($data['body']);
        $text = html_entity_decode(strip_tags($data['body']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (preg_replace('/[\s\x{00A0}\x{200B}]+/u', '', $text) === '') {
            throw ValidationException::withMessages(['body' => 'Enter page content before saving.']);
        }

        $uploads = new OfferServiceUpload('additional-pages');
        try {
            DB::transaction(function () use ($request, $page, $data, $uploads) {
                AdditionalPage::orderBy('id')->lockForUpdate()->get();
                if ($page->exists) {
                    $page->refresh();
                } else {
                    $page->page_key = 'additional-page-'.Str::uuid();
                }
                $page->fill(Arr::only($data, [
                    'name', 'slug', 'hero_title', 'hero_accessible_label', 'body',
                    'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'display_order',
                ]));
                $page->is_published = $request->boolean('is_published');
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'));
                $page->save();
                CmsOrder::place(AdditionalPage::query(), $page, $data['display_order']);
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
    }
}
