<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InsightArticle;
use App\Models\InsightCategory;
use App\Models\InsightPage;
use App\Models\InsightSlugRedirect;
use App\Models\PageSeo;
use App\Support\CmsOrder;
use App\Support\InsightsImage;
use App\Support\InsightsValidation;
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

class InsightArticleController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        $categories = InsightCategory::orderBy('display_order')->orderBy('id')->get();
        if ($request->ajax()) {
            $request->validate([
                'category_id' => ['nullable', 'integer', 'exists:insight_categories,id'],
                'enabled' => ['nullable', Rule::in(['0', '1'])],
            ]);
            $query = InsightArticle::query()->select('insight_articles.*')->with('category')
                ->when($request->filled('category_id'), fn ($query) => $query->where('insight_category_id', $request->integer('category_id')))
                ->when($request->filled('enabled'), fn ($query) => $query->where('is_enabled', $request->boolean('enabled')));

            return $dataTables->eloquent($query)
                ->editColumn('title', fn (InsightArticle $record) => view('admin.insights.articles.title', compact('record'))->render())
                ->filterColumn('title', function ($query, string $keyword) {
                    $query->where(function ($query) use ($keyword) {
                        $query->where('title', 'like', '%'.$keyword.'%')->orWhere('slug', 'like', '%'.$keyword.'%');
                    });
                })
                ->editColumn('image_path', fn (InsightArticle $record) => view('admin.insights.articles.thumbnail', compact('record'))->render())
                ->addColumn('status', fn (InsightArticle $record) => view('admin.insights.status', ['enabled' => $record->is_enabled])->render())
                ->editColumn('display_date', fn (InsightArticle $record) => $record->display_date?->format('d M Y') ?? '—')
                ->addColumn('actions', fn (InsightArticle $record) => view('admin.insights.actions', ['record' => $record, 'resource' => 'articles', 'enabled' => $record->is_enabled])->render())
                ->rawColumns(['title', 'image_path', 'status', 'actions'])->make(true);
        }

        return view('admin.insights.articles.index', compact('categories'));
    }

    public function create(): View
    {
        $page = InsightPage::where('page_key', 'insights')->firstOrFail();
        $article = new InsightArticle([
            'is_enabled' => true, 'show_community' => true, 'show_cta' => true,
            'display_order' => $page->articles()->count() + 1,
            'body_sections' => [['heading' => '', 'paragraphs' => ['']]], 'source_links' => [],
            'sources_heading' => 'Sources and further reading',
            'back_link_text' => 'Back to Insights',
            'back_link_url' => '/insights',
            'community_heading' => 'Want more practical insight?',
            'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
            'community_button_text' => $page->community_button_text, 'community_button_url' => $page->community_button_url,
            'cta_heading' => $page->cta_heading, 'cta_description' => $page->cta_description,
            'cta_button_text' => $page->cta_button_text, 'cta_button_url' => $page->cta_button_url,
        ]);
        $categories = InsightCategory::orderBy('display_order')->orderBy('id')->get();

        return view('admin.insights.articles.form', compact('article', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new InsightArticle);

        return to_route('admin.insights.articles.index')->with('success', 'Insight article added.');
    }

    public function edit(InsightArticle $article): View
    {
        abort_unless($article->page?->page_key === 'insights', 404);
        $article->load('seo');
        $categories = InsightCategory::orderBy('display_order')->orderBy('id')->get();

        return view('admin.insights.articles.form', compact('article', 'categories'));
    }

    public function update(Request $request, InsightArticle $article): RedirectResponse
    {
        $this->save($request, $article);

        return to_route('admin.insights.articles.index')->with('success', 'Insight article updated.');
    }

    public function toggle(InsightArticle $article): JsonResponse
    {
        DB::transaction(function () use ($article) {
            $page = InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            abort_unless($article->insight_page_id === $page->id, 404);
            $article->refresh();
            $article->update(['is_enabled' => ! $article->is_enabled]);
        });

        return response()->json(['message' => $article->is_enabled ? 'Insight article enabled.' : 'Insight article disabled.', 'is_enabled' => $article->is_enabled]);
    }

    public function destroy(InsightArticle $article): JsonResponse
    {
        $paths = DB::transaction(function () use ($article) {
            $page = InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            abort_unless($article->insight_page_id === $page->id, 404);
            $article->refresh()->load('seo');
            $paths = [$article->image_path, $article->seo?->og_image_path];
            $article->seo?->delete();
            $article->delete();
            CmsOrder::normalize($page->articles()->getQuery());

            return $paths;
        });
        foreach ($paths as $path) {
            InsightsImage::delete($path);
        }

        return response()->json(['message' => 'Insight article deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array', 'min:1', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($data) {
            $page = InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder($page->articles()->getQuery(), $data['order']);
        });

        return response()->json(['message' => 'Article order updated.']);
    }

    private function save(Request $request, InsightArticle $article): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'back_link_text' => ['required', 'string', 'max:255'],
            'back_link_url' => InsightsValidation::destination(),
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('insight_articles')->ignore($article)],
            'insight_category_id' => ['required', 'integer', 'exists:insight_categories,id'],
            'summary' => ['required', 'string', 'max:5000'],
            'lead_paragraph' => ['required', 'string', 'max:5000'],
            'image' => InsightsValidation::image(1440, 700, 500, ! $article->exists),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'display_date' => ['nullable', 'date_format:Y-m-d'],
            'body_sections' => ['required', 'array', 'min:1', 'max:50'],
            'body_sections.*' => ['required', 'array:heading,paragraphs'],
            'body_sections.*.heading' => ['nullable', 'string', 'max:255'],
            'body_sections.*.paragraphs' => ['required', 'array', 'min:1', 'max:30'],
            'body_sections.*.paragraphs.*' => ['required', 'string', 'max:10000'],
            'sources_heading' => ['nullable', 'required_with:source_links', 'string', 'max:255'],
            'source_links' => ['nullable', 'array', 'max:50'],
            'source_links.*' => ['required', 'array:label,url,open_in_new_tab'],
            'source_links.*.label' => ['required', 'string', 'max:255'],
            'source_links.*.url' => InsightsValidation::destination(),
            'source_links.*.open_in_new_tab' => ['nullable', 'boolean'],
            'community_heading' => ['required', 'string', 'max:255'],
            'community_description' => ['required', 'string', 'max:5000'],
            'community_button_text' => ['required', 'string', 'max:255'],
            'community_button_url' => InsightsValidation::destination(),
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => InsightsValidation::destination(),
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
            'show_community' => ['nullable', 'boolean'], 'show_cta' => ['nullable', 'boolean'],
        ] + InsightsValidation::seo(), InsightsValidation::messages());
        $uploads = new InsightsImage;
        try {
            DB::transaction(function () use ($request, $article, $data, $uploads) {
                $page = InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
                if ($article->exists) {
                    $article->refresh();
                    abort_unless($article->insight_page_id === $page->id, 404);
                }
                // The parent lock serializes checks across current and historical slugs.
                if (InsightArticle::where('slug', $data['slug'])->when($article->exists, fn ($query) => $query->whereKeyNot($article->id))->exists() ||
                    InsightSlugRedirect::where('slug', $data['slug'])->when($article->exists, fn ($query) => $query->where('insight_article_id', '!=', $article->id))->exists()) {
                    throw ValidationException::withMessages(['slug' => 'This slug is already used by an article or an existing redirect.']);
                }
                $oldSlug = $article->exists ? $article->slug : null;
                $article->fill(Arr::except($data, array_merge(array_keys(InsightsValidation::seo()), ['image'])));
                $article->insight_page_id = $page->id;
                if (! $article->exists) {
                    $article->page_key = 'insight-'.Str::uuid();
                }
                foreach (['is_enabled', 'show_community', 'show_cta'] as $field) {
                    $article->$field = $request->boolean($field);
                }
                $article->body_sections = array_values(array_map(function ($section) {
                    $section['paragraphs'] = array_values($section['paragraphs']);

                    return $section;
                }, $data['body_sections']));
                $article->source_links = array_values(array_map(function ($link) {
                    $link['open_in_new_tab'] = filter_var($link['open_in_new_tab'] ?? false, FILTER_VALIDATE_BOOLEAN);

                    return $link;
                }, $data['source_links'] ?? []));
                $uploads->replace($article, 'image_path', $request->file('image'));
                if ($request->hasFile('image')) {
                    [$article->image_width, $article->image_height] = getimagesize(public_path($article->image_path));
                }
                $article->save();
                if ($oldSlug && $oldSlug !== $article->slug) {
                    $article->redirects()->where('slug', $article->slug)->delete();
                    $article->redirects()->firstOrCreate(['slug' => $oldSlug]);
                }
                CmsOrder::place($page->articles()->getQuery(), $article, $data['display_order']);
                $seo = PageSeo::firstOrNew(['page_key' => $article->page_key]);
                $seo->fill(Arr::only($data, InsightsValidation::SEO_FIELDS));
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
