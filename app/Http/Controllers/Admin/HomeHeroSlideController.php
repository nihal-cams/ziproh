<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeHeroSlide;
use App\Models\HomePage;
use App\Support\CmsOrder;
use App\Support\HomeImage;
use App\Support\WebDestination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class HomeHeroSlideController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = HomeHeroSlide::query()->select([
                'id',
                'heading',
                'description',
                'image_path',
                'image_alt',
                'primary_button_text',
                'primary_button_url',
                'secondary_button_text',
                'secondary_button_url',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (HomeHeroSlide $record) => '<img class="img-thumbnail object-fit-contain me-2" src="'.e(asset($record->image_path)).'" alt="" width="48" height="48">'.e($record->heading))
                ->addColumn('status', fn (HomeHeroSlide $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (HomeHeroSlide $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.home.slides.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.home.slides.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.home.slides.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.home.slides.index');
    }

    public function create(): View
    {
        $record = new HomeHeroSlide(['is_enabled' => true, 'display_order' => min(999, (HomeHeroSlide::max('display_order') ?? 0) + 1)]);

        return view('admin.home.slides.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new HomeHeroSlide);

        return to_route('admin.home.slides.index')->with('success', 'Record added.');
    }

    public function edit(HomeHeroSlide $record): View
    {
        return view('admin.home.slides.form', compact('record'));
    }

    public function update(Request $request, HomeHeroSlide $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.home.slides.index')->with('success', 'Record updated.');
    }

    public function toggle(HomeHeroSlide $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = HomeHeroSlide::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(HomeHeroSlide $record): JsonResponse
    {
        $oldImage = DB::transaction(function () use ($record) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            $locked = HomeHeroSlide::whereKey($record)->lockForUpdate()->firstOrFail();
            $path = $locked->image_path;
            $locked->delete();
            CmsOrder::normalize(HomeHeroSlide::query());

            return $path;
        });
        HomeImage::delete($oldImage);

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:home_hero_slides,id']]);
        DB::transaction(function () use ($data) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(HomeHeroSlide::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, HomeHeroSlide $record): void
    {
        $validated = $request->validate([
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => [$record->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1125,height=640', 'max:300'],
            'image_alt' => ['required', 'string', 'max:255'],
            'primary_button_text' => ['required', 'string', 'max:255'],
            'primary_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'secondary_button_text' => ['nullable', 'string', 'max:255', 'required_with:secondary_button_url'],
            'secondary_button_url' => ['nullable', 'string', 'max:2048', 'required_with:secondary_button_text', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
            'image.dimensions' => 'Image must meet these pixel dimensions: width 1125, height 640.',
            'image.max' => 'Image must be 300 KB or smaller.',
            'image.mimes' => 'Image must be JPG, PNG, or WebP.',
        ]);
        $newImage = null;
        $oldImage = null;
        try {
            DB::transaction(function () use ($request, $validated, $record, &$newImage, &$oldImage) {
                $page = HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(HomeHeroSlide::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'heading',
                    'description',
                    'image_alt',
                    'primary_button_text',
                    'primary_button_url',
                    'secondary_button_text',
                    'secondary_button_url',
                ])->all());
                $record->home_page_id = $page->id;
                $record->is_enabled = $request->boolean('is_enabled');
                if ($request->hasFile('image')) {
                    $oldImage = $record->image_path;
                    $record->image_path = $newImage = HomeImage::upload($request->file('image'));
                }
                $record->save();
                CmsOrder::place(HomeHeroSlide::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {
            HomeImage::delete($newImage);
            throw $exception;
        }
        HomeImage::delete($oldImage);
    }
}
