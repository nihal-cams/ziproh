<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\AboutValue;
use App\Support\AboutImage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AboutValueController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = AboutValue::query()->select([
                'id',
                'title',
                'description',
                'image_path',
                'image_alt',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (AboutValue $record) => '<img class="img-thumbnail cms-icon-thumbnail object-fit-contain me-2" src="'.e(asset($record->image_path)).'" alt="" width="48" height="48">'.e($record->title))
                ->addColumn('status', fn (AboutValue $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (AboutValue $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.about.values.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.about.values.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.about.values.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.about.values.index');
    }

    public function create(): View
    {
        $record = new AboutValue(['is_enabled' => true, 'display_order' => min(999, (AboutValue::max('display_order') ?? 0) + 1)]);

        return view('admin.about.values.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new AboutValue);

        return to_route('admin.about.values.index')->with('success', 'Record added.');
    }

    public function edit(AboutValue $record): View
    {
        return view('admin.about.values.form', compact('record'));
    }

    public function update(Request $request, AboutValue $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.about.values.index')->with('success', 'Record updated.');
    }

    public function toggle(AboutValue $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = AboutValue::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(AboutValue $record): JsonResponse
    {
        $oldImage = DB::transaction(function () use ($record) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            $locked = AboutValue::whereKey($record)->lockForUpdate()->firstOrFail();
            $path = $locked->image_path;
            $locked->delete();
            CmsOrder::normalize(AboutValue::query());

            return $path;
        });
        AboutImage::delete($oldImage);

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:about_values,id']]);
        DB::transaction(function () use ($data) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(AboutValue::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, AboutValue $record): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => [$record->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=42,height=42', 'max:100'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
            'image.dimensions' => 'Image must meet these pixel dimensions: width 42, height 42.',
            'image.max' => 'Image must be 100 KB or smaller.',
            'image.mimes' => 'Image must be JPG, PNG, or WebP.',
        ]);
        $newImage = null;
        $oldImage = null;
        try {
            DB::transaction(function () use ($request, $validated, $record, &$newImage, &$oldImage) {
                $page = AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(AboutValue::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'title',
                    'description',
                    'image_alt',
                ])->all());
                $record->about_page_id = $page->id;
                $record->is_enabled = $request->boolean('is_enabled');
                if ($request->hasFile('image')) {
                    $oldImage = $record->image_path;
                    $record->image_path = $newImage = AboutImage::upload($request->file('image'));
                }
                $record->save();
                CmsOrder::place(AboutValue::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {
            AboutImage::delete($newImage);
            throw $exception;
        }
        AboutImage::delete($oldImage);
    }
}
