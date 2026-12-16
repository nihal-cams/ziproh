<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePage;
use App\Models\Testimonial;
use App\Support\CmsOrder;
use App\Support\TestimonialImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class TestimonialController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Testimonial::query()->select([
                'id',
                'quote',
                'person_name',
                'person_role',
                'organisation_name',
                'image_path',
                'image_alt',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (Testimonial $record) => '<img class="img-thumbnail object-fit-contain me-2" src="'.e(asset($record->image_path)).'" alt="" width="48" height="48">'.e($record->person_name))
                ->addColumn('status', fn (Testimonial $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (Testimonial $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.testimonials.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.testimonials.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.testimonials.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.testimonials.index');
    }

    public function create(): View
    {
        $record = new Testimonial(['is_enabled' => true, 'display_order' => min(999, (Testimonial::max('display_order') ?? 0) + 1)]);

        return view('admin.testimonials.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Testimonial);

        return to_route('admin.testimonials.index')->with('success', 'Record added.');
    }

    public function edit(Testimonial $record): View
    {
        return view('admin.testimonials.form', compact('record'));
    }

    public function update(Request $request, Testimonial $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.testimonials.index')->with('success', 'Record updated.');
    }

    public function toggle(Testimonial $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = Testimonial::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(Testimonial $record): JsonResponse
    {
        $oldImage = DB::transaction(function () use ($record) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            $locked = Testimonial::whereKey($record)->lockForUpdate()->firstOrFail();
            $path = $locked->image_path;
            $locked->delete();
            CmsOrder::normalize(Testimonial::query());

            return $path;
        });
        TestimonialImage::delete($oldImage);

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:testimonials,id']]);
        DB::transaction(function () use ($data) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(Testimonial::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, Testimonial $record): void
    {
        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:5000'],
            'person_name' => ['required', 'string', 'max:255'],
            'person_role' => ['nullable', 'string', 'max:255'],
            'organisation_name' => ['required', 'string', 'max:255'],
            'image' => [$record->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=1200,max_height=600', 'max:200'],
            'image_alt' => ['required', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
            'image.dimensions' => 'Image must meet these pixel dimensions: maximum width 1200, maximum height 600.',
            'image.max' => 'Image must be 200 KB or smaller.',
            'image.mimes' => 'Image must be JPG, PNG, or WebP.',
        ]);
        $newImage = null;
        $oldImage = null;
        try {
            DB::transaction(function () use ($request, $validated, $record, &$newImage, &$oldImage) {
                $page = HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(Testimonial::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'quote',
                    'person_name',
                    'person_role',
                    'organisation_name',
                    'image_alt',
                ])->all());
                $record->is_enabled = $request->boolean('is_enabled');
                if ($request->hasFile('image')) {
                    $oldImage = $record->image_path;
                    $record->image_path = $newImage = TestimonialImage::upload($request->file('image'));
                }
                $record->save();
                CmsOrder::place(Testimonial::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {
            TestimonialImage::delete($newImage);
            throw $exception;
        }
        TestimonialImage::delete($oldImage);
    }
}
