<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\AboutSocialInitiative;
use App\Support\AboutImage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AboutSocialInitiativeController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = AboutSocialInitiative::query()->select([
                'id',
                'title',
                'description',
                'image_path',
                'image_alt',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (AboutSocialInitiative $record) => '<img class="img-thumbnail object-fit-contain me-2" src="'.e(asset($record->image_path)).'" alt="" width="48" height="48">'.e($record->title))
                ->addColumn('status', fn (AboutSocialInitiative $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (AboutSocialInitiative $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.about.social-initiatives.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.about.social-initiatives.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.about.social-initiatives.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.about.social-initiatives.index');
    }

    public function create(): View
    {
        $record = new AboutSocialInitiative(['is_enabled' => true, 'display_order' => min(999, (AboutSocialInitiative::max('display_order') ?? 0) + 1)]);

        return view('admin.about.social-initiatives.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new AboutSocialInitiative);

        return to_route('admin.about.social-initiatives.index')->with('success', 'Record added.');
    }

    public function edit(AboutSocialInitiative $record): View
    {
        return view('admin.about.social-initiatives.form', compact('record'));
    }

    public function update(Request $request, AboutSocialInitiative $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.about.social-initiatives.index')->with('success', 'Record updated.');
    }

    public function toggle(AboutSocialInitiative $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = AboutSocialInitiative::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(AboutSocialInitiative $record): JsonResponse
    {
        $oldImage = DB::transaction(function () use ($record) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            $locked = AboutSocialInitiative::whereKey($record)->lockForUpdate()->firstOrFail();
            $path = $locked->image_path;
            $locked->delete();
            CmsOrder::normalize(AboutSocialInitiative::query());

            return $path;
        });
        AboutImage::delete($oldImage);

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:about_social_initiatives,id']]);
        DB::transaction(function () use ($data) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(AboutSocialInitiative::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, AboutSocialInitiative $record): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => [$record->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=1920,max_height=1280', 'max:500'],
            'image_alt' => ['required', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
            'image.dimensions' => 'Image must meet these pixel dimensions: maximum width 1920, maximum height 1280.',
            'image.max' => 'Image must be 500 KB or smaller.',
            'image.mimes' => 'Image must be JPG, PNG, or WebP.',
        ]);
        $newImage = null;
        $oldImage = null;
        try {
            DB::transaction(function () use ($request, $validated, $record, &$newImage, &$oldImage) {
                $page = AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(AboutSocialInitiative::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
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
                CmsOrder::place(AboutSocialInitiative::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {
            AboutImage::delete($newImage);
            throw $exception;
        }
        AboutImage::delete($oldImage);
    }
}
