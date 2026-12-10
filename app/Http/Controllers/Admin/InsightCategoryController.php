<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InsightCategory;
use App\Models\InsightPage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class InsightCategoryController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            return $dataTables->eloquent(InsightCategory::query()->withCount('articles'))
                ->addColumn('status', fn (InsightCategory $record) => view('admin.insights.status', ['enabled' => $record->is_enabled])->render())
                ->addColumn('actions', fn (InsightCategory $record) => view('admin.insights.actions', ['record' => $record, 'resource' => 'categories', 'enabled' => $record->is_enabled])->render())
                ->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.insights.categories.index');
    }

    public function create(): View
    {
        $category = new InsightCategory(['is_enabled' => true, 'display_order' => InsightCategory::count() + 1]);

        return view('admin.insights.categories.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new InsightCategory);

        return to_route('admin.insights.categories.index')->with('success', 'Insight category added.');
    }

    public function edit(InsightCategory $category): View
    {
        return view('admin.insights.categories.form', compact('category'));
    }

    public function update(Request $request, InsightCategory $category): RedirectResponse
    {
        $this->save($request, $category);

        return to_route('admin.insights.categories.index')->with('success', 'Insight category updated.');
    }

    public function toggle(InsightCategory $category): JsonResponse
    {
        DB::transaction(function () use ($category) {
            InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            $category->refresh();
            $category->update(['is_enabled' => ! $category->is_enabled]);
        });

        return response()->json(['message' => $category->is_enabled ? 'Category enabled.' : 'Category disabled. Its enabled articles remain accessible directly.', 'is_enabled' => $category->is_enabled]);
    }

    public function destroy(InsightCategory $category): JsonResponse
    {
        DB::transaction(function () use ($category) {
            InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            $category->refresh();
            if ($category->articles()->exists()) {
                throw ValidationException::withMessages(['category' => 'Reassign this category’s articles before deleting it.']);
            }
            $category->delete();
            CmsOrder::normalize(InsightCategory::query());
        });

        return response()->json(['message' => 'Insight category deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array', 'min:1', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($data) {
            InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(InsightCategory::query(), $data['order']);
        });

        return response()->json(['message' => 'Category order updated.']);
    }

    private function save(Request $request, InsightCategory $category): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
        DB::transaction(function () use ($request, $category, $data) {
            InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
            if ($category->exists) {
                $category->refresh();
            }
            $category->fill($data);
            $category->slug = $this->uniqueSlug($data['name'], $category);
            $category->is_enabled = $request->boolean('is_enabled');
            $category->save();
            CmsOrder::place(InsightCategory::query(), $category, $data['display_order']);
        });
    }

    private function uniqueSlug(string $name, InsightCategory $category): string
    {
        $base = rtrim(substr(Str::slug($name), 0, 170), '-') ?: 'category';
        if ($base === 'all') {
            $base = 'all-category';
        }
        $slug = $base;
        $suffix = 2;
        while (InsightCategory::where('slug', $slug)->when($category->exists, fn ($query) => $query->whereKeyNot($category->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
