<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeClarityItem;
use App\Models\HomePage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class HomeClarityItemController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = HomeClarityItem::query()->select([
                'id',
                'description',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (HomeClarityItem $record) => e($record->description))
                ->addColumn('status', fn (HomeClarityItem $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (HomeClarityItem $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.home.clarity-items.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.home.clarity-items.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.home.clarity-items.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.home.clarity-items.index');
    }

    public function create(): View
    {
        $record = new HomeClarityItem(['is_enabled' => true, 'display_order' => min(999, (HomeClarityItem::max('display_order') ?? 0) + 1)]);

        return view('admin.home.clarity-items.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new HomeClarityItem);

        return to_route('admin.home.clarity-items.index')->with('success', 'Record added.');
    }

    public function edit(HomeClarityItem $record): View
    {
        return view('admin.home.clarity-items.form', compact('record'));
    }

    public function update(Request $request, HomeClarityItem $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.home.clarity-items.index')->with('success', 'Record updated.');
    }

    public function toggle(HomeClarityItem $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = HomeClarityItem::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(HomeClarityItem $record): JsonResponse
    {

        DB::transaction(function () use ($record) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            $record->delete();
            CmsOrder::normalize(HomeClarityItem::query());
        });

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:home_clarity_items,id']]);
        DB::transaction(function () use ($data) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(HomeClarityItem::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, HomeClarityItem $record): void
    {
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:5000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $record) {
                $page = HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(HomeClarityItem::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'description',
                ])->all());
                $record->home_page_id = $page->id;
                $record->is_enabled = $request->boolean('is_enabled');
                $record->save();
                CmsOrder::place(HomeClarityItem::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {

            throw $exception;
        }

    }
}
