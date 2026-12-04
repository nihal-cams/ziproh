<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZiprohWayFeelCard;
use App\Models\ZiprohWayPage;
use App\Support\ZiprohWayImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ZiprohWayFeelCardController extends Controller
{
    public function index(Request $request, DataTables $dataTables)
    {
        $query = ZiprohWayFeelCard::query()
            ->select(['id', 'image_path', 'description', 'display_order', 'is_enabled', 'created_at'])
            ->orderBy('display_order')
            ->orderBy('id');

        if ($request->ajax()) {
            return $dataTables->eloquent($query)
                ->editColumn('image_path', function (ZiprohWayFeelCard $card): string {
                    return '<img src="'.e(asset($card->image_path)).'" alt="" width="48" height="48" style="object-fit:contain">';
                })
                ->addColumn('status', fn (ZiprohWayFeelCard $card) => '<span class="badge rounded-pill '.($card->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($card->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (ZiprohWayFeelCard $card): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.route('admin.ziproh-way.cards.edit', $card).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.ziproh-way.cards.toggle', $card)).'" aria-label="'.($card->is_enabled ? 'Disable' : 'Enable').' feel card">'.($card->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.ziproh-way.cards.destroy', $card)).'" data-delete-label="feel card">Delete</button>';
                })
                ->rawColumns(['image_path', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.ziproh-way.cards.index');
    }

    public function create(): View
    {
        $card = new ZiprohWayFeelCard(['is_enabled' => true, 'display_order' => (ZiprohWayFeelCard::max('display_order') ?? 0) + 1]);
        return view('admin.ziproh-way.cards.form', compact('card'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        unset($data['remove_image']);
        $data['ziproh_way_page_id'] = ZiprohWayPage::where('page_key', 'the-ziproh-way')->value('id');
        $data['is_enabled'] = $request->boolean('is_enabled');
        if ($request->hasFile('image')) {
            $data['image_path'] = ZiprohWayImage::upload($request->file('image'));
        }
        ZiprohWayFeelCard::create($data);
        return to_route('admin.ziproh-way.cards.index')->with('success', 'Feel card added.');
    }

    public function edit(ZiprohWayFeelCard $card): View
    {
        return view('admin.ziproh-way.cards.form', compact('card'));
    }

    public function update(Request $request, ZiprohWayFeelCard $card): RedirectResponse
    {
        $data = $this->validated($request, false);
        $data['is_enabled'] = $request->boolean('is_enabled');
        $oldImage = $card->image_path;
        $newImage = null;
        if ($request->hasFile('image')) {
            $data['image_path'] = $newImage = ZiprohWayImage::upload($request->file('image'));
        } elseif ($request->boolean('remove_image') && $oldImage && str_starts_with($oldImage, 'uploads/ziproh-way/')) {
            $data['image_path'] = null;
        }

        try {
            $card->update($data);
        } catch (\Throwable $exception) {
            ZiprohWayImage::delete($newImage);
            throw $exception;
        }

        if (($request->hasFile('image') || $request->boolean('remove_image')) && $oldImage !== $card->image_path) {
            ZiprohWayImage::delete($oldImage);
        }
        return to_route('admin.ziproh-way.cards.index')->with('success', 'Feel card updated.');
    }

    public function destroy(Request $request, ZiprohWayFeelCard $card): RedirectResponse|JsonResponse
    {
        $oldImage = $card->image_path;
        $card->delete();
        ZiprohWayImage::delete($oldImage);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Feel card deleted.']);
        }

        return back()->with('success', 'Feel card deleted.');
    }

    public function toggle(Request $request, ZiprohWayFeelCard $card): RedirectResponse|JsonResponse
    {
        $card->update(['is_enabled' => !$card->is_enabled]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $card->is_enabled ? 'Feel card enabled.' : 'Feel card disabled.',
                'is_enabled' => $card->is_enabled,
            ]);
        }

        return back()->with('success', $card->is_enabled ? 'Feel card enabled.' : 'Feel card disabled.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:ziproh_way_feel_cards,id']]);
        DB::transaction(function () use ($data) {
            foreach ($data['order'] as $position => $id) {
                ZiprohWayFeelCard::whereKey($id)->update(['display_order' => $position + 1]);
            }
        });
        return back()->with('success', 'Card order saved.');
    }

    private function validated(Request $request, bool $requiredImage): array
    {
        return $request->validate([
            'image' => [$requiredImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=400,height=400', 'max:100'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'image.required' => 'Choose an icon image for this card.',
            'image.image' => 'Choose a valid image file.',
            'image.mimes' => 'The icon must be JPG, PNG, or WebP.',
            'image.dimensions' => 'The feel-card image must be exactly 400 × 400 pixels.',
            'image.max' => 'The feel-card image must be 100 KB or smaller.',
        ]);
    }
}
