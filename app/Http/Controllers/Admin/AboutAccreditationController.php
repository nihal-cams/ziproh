<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutAccreditation;
use App\Models\AboutPage;
use App\Support\AboutImage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AboutAccreditationController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = AboutAccreditation::query()->select([
                'id',
                'name',
                'image_path',
                'image_alt',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (AboutAccreditation $record) => '<img class="img-thumbnail object-fit-contain me-2" src="'.e(asset($record->image_path)).'" alt="" width="48" height="48">'.e($record->name))
                ->addColumn('status', fn (AboutAccreditation $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (AboutAccreditation $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.about.accreditations.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.about.accreditations.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.about.accreditations.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.about.accreditations.index');
    }

    public function create(): View
    {
        $record = new AboutAccreditation(['is_enabled' => true, 'display_order' => min(999, (AboutAccreditation::max('display_order') ?? 0) + 1)]);

        return view('admin.about.accreditations.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new AboutAccreditation);

        return to_route('admin.about.accreditations.index')->with('success', 'Record added.');
    }

    public function edit(AboutAccreditation $record): View
    {
        return view('admin.about.accreditations.form', compact('record'));
    }

    public function update(Request $request, AboutAccreditation $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.about.accreditations.index')->with('success', 'Record updated.');
    }

    public function toggle(AboutAccreditation $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = AboutAccreditation::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(AboutAccreditation $record): JsonResponse
    {
        $oldImage = DB::transaction(function () use ($record) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            $locked = AboutAccreditation::whereKey($record)->lockForUpdate()->firstOrFail();
            $path = $locked->image_path;
            $locked->delete();
            CmsOrder::normalize(AboutAccreditation::query());

            return $path;
        });
        AboutImage::delete($oldImage);

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:about_accreditations,id']]);
        DB::transaction(function () use ($data) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(AboutAccreditation::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, AboutAccreditation $record): void
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => [$record->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=2000,max_height=2000', 'max:1024'],
            'image_alt' => ['required', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
            'image.dimensions' => 'Image must meet these pixel dimensions: maximum width 2000, maximum height 2000.',
            'image.max' => 'Image must be 1024 KB or smaller.',
            'image.mimes' => 'Image must be JPG, PNG, or WebP.',
        ]);
        $newImage = null;
        $oldImage = null;
        try {
            DB::transaction(function () use ($request, $validated, $record, &$newImage, &$oldImage) {
                $page = AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(AboutAccreditation::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'name',
                    'image_alt',
                ])->all());
                $record->about_page_id = $page->id;
                $record->is_enabled = $request->boolean('is_enabled');
                if ($request->hasFile('image')) {
                    $oldImage = $record->image_path;
                    $record->image_path = $newImage = AboutImage::upload($request->file('image'));
                    [$record->image_width, $record->image_height] = getimagesize(public_path($newImage));
                }
                $record->save();
                CmsOrder::place(AboutAccreditation::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {
            AboutImage::delete($newImage);
            throw $exception;
        }
        AboutImage::delete($oldImage);
    }
}
