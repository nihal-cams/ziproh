<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\HomePage;
use App\Models\CaseStudyPage;
use App\Models\CaseStudySlugRedirect;
use App\Models\PageSeo;
use App\Support\CmsOrder;
use App\Support\CaseStudyImage;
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

class CaseStudyController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = CaseStudy::query()->select(['id', 'title', 'slug', 'category_label', 'display_order', 'is_enabled', 'image_path', 'image_alt']);

            return $dataTables->eloquent($query)
                ->editColumn('title', fn (CaseStudy $record) => view('admin.insights.articles.title', compact('record'))->render())
                ->filterColumn('title', function ($query, string $keyword) {
                    $query->where(function ($query) use ($keyword) {
                        $query->where('title', 'like', '%'.$keyword.'%')->orWhere('slug', 'like', '%'.$keyword.'%');
                    });
                })
                ->editColumn('image_path', fn (CaseStudy $record) => view('admin.case-studies.studies.thumbnail', compact('record'))->render())
                ->addColumn('status', fn (CaseStudy $record) => view('admin.insights.status', ['enabled' => $record->is_enabled])->render())
                ->addColumn('actions', fn (CaseStudy $record) => view('admin.case-studies.studies.actions', compact('record'))->render())
                ->rawColumns(['title', 'image_path', 'status', 'actions'])->make(true);
        }

        return view('admin.case-studies.studies.index');
    }

    public function create(): View
    {
        $page = CaseStudyPage::where('page_key', 'case-studies')->firstOrFail();
        $study = new CaseStudy([
            'is_enabled' => true,
            'display_order' => min(999, $page->studies()->count() + 1),
            'back_link_text' => 'Back to case studies',
            'back_link_url' => '/case-studies',
            'position_heading' => 'The position we found',
            'action_heading' => 'The action we took with the organisation',
            'outcome_heading' => 'The verified outcome',
            'challenge_heading' => 'Facing a similar challenge?',
            'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
            'challenge_button_text' => 'Talk to ZIPROH about your organisation',
            'challenge_button_url' => '/contact',
            'cta_heading' => $page->cta_heading,
            'cta_description' => $page->cta_description,
            'cta_button_url' => $page->cta_button_url,
            'cta_button_text' => $page->cta_button_text,
        ]);

        return view('admin.case-studies.studies.form', compact('study'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new CaseStudy);

        return to_route('admin.case-studies.studies.index')->with('success', 'Case study added.');
    }

    public function edit(CaseStudy $study): View
    {
        abort_unless($study->page?->page_key === 'case-studies', 404);
        $study->load('seo');

        return view('admin.case-studies.studies.form', compact('study'));
    }

    public function update(Request $request, CaseStudy $study): RedirectResponse
    {
        $this->save($request, $study);

        return to_route('admin.case-studies.studies.index')->with('success', 'Case study updated.');
    }

    public function toggle(CaseStudy $study): JsonResponse
    {
        DB::transaction(function () use ($study) {
            $page = CaseStudyPage::where('page_key', 'case-studies')->lockForUpdate()->firstOrFail();
            abort_unless($study->case_study_page_id === $page->id, 404);
            $study->refresh();
            $study->update(['is_enabled' => ! $study->is_enabled]);
        });

        return response()->json(['message' => $study->is_enabled ? 'Case study enabled.' : 'Case study disabled.', 'is_enabled' => $study->is_enabled]);
    }

    public function destroy(CaseStudy $study): JsonResponse
    {
        $paths = DB::transaction(function () use ($study) {
            $page = CaseStudyPage::where('page_key', 'case-studies')->lockForUpdate()->firstOrFail();
            abort_unless($study->case_study_page_id === $page->id, 404);
            $study = CaseStudy::whereKey($study)->lockForUpdate()->with('seo')->firstOrFail();
            $paths = [$study->image_path, $study->seo?->og_image_path];
            $study->seo?->delete();
            $home = HomePage::where('page_key', 'home')->lockForUpdate()->first();
            $hasPlacement = $home && $home->caseStudies()->where('case_study_id', $study->id)->exists();
            $study->delete();
            if ($hasPlacement) {
                CmsOrder::normalize($home->caseStudies()->getQuery());
            }
            CmsOrder::normalize($page->studies()->getQuery());

            return $paths;
        });
        foreach ($paths as $path) {
            CaseStudyImage::delete($path);
        }

        return response()->json(['message' => 'Case study deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array', 'min:1', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($data) {
            $page = CaseStudyPage::where('page_key', 'case-studies')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder($page->studies()->getQuery(), $data['order']);
        });

        return response()->json(['message' => 'Case study order updated.']);
    }

    private function save(Request $request, CaseStudy $study): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'back_link_text' => ['required', 'string', 'max:255'],
            'back_link_url' => OfferServiceValidation::destination(),
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('case_studies')->ignore($study)],
            'category_label' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:5000'],
            'image' => OfferServiceValidation::configuredImage('case_study', ! $study->exists),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'highlights' => ['required', 'array', 'list', 'size:3'],
            'highlights.*' => ['required', 'array:text,icon_key'],
            'highlights.*.text' => ['required', 'string', 'max:255'],
            'highlights.*.icon_key' => ['required', Rule::in(CaseStudy::ICONS)],
            'position_heading' => ['required', 'string', 'max:255'],
            'position_description' => ['required', 'string', 'max:5000'],
            'action_heading' => ['required', 'string', 'max:255'],
            'action_description' => ['required', 'string', 'max:5000'],
            'outcome_heading' => ['required', 'string', 'max:255'],
            'outcome_description' => ['required', 'string', 'max:5000'],
            'challenge_heading' => ['required', 'string', 'max:255'],
            'challenge_description' => ['required', 'string', 'max:5000'],
            'challenge_button_text' => ['required', 'string', 'max:255'],
            'challenge_button_url' => OfferServiceValidation::destination(),
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => OfferServiceValidation::destination(),
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
        ] + OfferServiceValidation::seo());
        $uploads = new CaseStudyImage;
        try {
            DB::transaction(function () use ($request, $study, $data, $uploads) {
                $page = CaseStudyPage::where('page_key', 'case-studies')->lockForUpdate()->firstOrFail();
                if ($study->exists) {
                    $study->refresh();
                    abort_unless($study->case_study_page_id === $page->id, 404);
                }
                // The parent lock serializes checks across current and historical slugs.
                if (CaseStudy::where('slug', $data['slug'])->when($study->exists, fn ($query) => $query->whereKeyNot($study->id))->exists() ||
                    CaseStudySlugRedirect::where('slug', $data['slug'])->when($study->exists, fn ($query) => $query->where('case_study_id', '!=', $study->id))->exists()) {
                    throw ValidationException::withMessages(['slug' => 'This slug is already used by a study or an existing redirect.']);
                }
                $oldSlug = $study->exists ? $study->slug : null;
                $study->fill(Arr::except($data, array_merge(array_keys(OfferServiceValidation::seo()), ['image'])));
                $study->case_study_page_id = $page->id;
                if (! $study->exists) {
                    $key = Str::uuid();
                    $study->page_key = 'case-study-'.$key;
                    $study->listing_anchor = 'case-'.$key;
                }
                $study->is_enabled = $request->boolean('is_enabled');
                $uploads->replace($study, 'image_path', $request->file('image'));
                $study->save();
                if ($oldSlug && $oldSlug !== $study->slug) {
                    $study->redirects()->where('slug', $study->slug)->delete();
                    $study->redirects()->firstOrCreate(['slug' => $oldSlug]);
                }
                CmsOrder::place($page->studies()->getQuery(), $study, $data['display_order']);
                $seo = PageSeo::firstOrNew(['page_key' => $study->page_key]);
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
