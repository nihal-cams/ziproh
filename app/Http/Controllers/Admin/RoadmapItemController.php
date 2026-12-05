<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoadmapItem;
use App\Models\RoadmapPage;
use App\Models\RoadmapStage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class RoadmapItemController extends Controller
{
    public function index(Request $request, DataTables $dataTables)
    {
        $stages = $this->stages();
        $query = RoadmapItem::query()->select('roadmap_items.*')->with('stage')
            ->whereIn('roadmap_stage_id', $stages->modelKeys());
        if ($request->filled('stage_id')) {
            $request->validate(['stage_id' => ['integer', Rule::in($stages->modelKeys())]]);
            $query->where('roadmap_stage_id', $request->integer('stage_id'));
        }

        if ($request->ajax()) {
            return $dataTables->eloquent($query)
                ->addColumn('status', fn (RoadmapItem $item) => '<span class="badge rounded-pill '.($item->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($item->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (RoadmapItem $item): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.roadmap.items.edit', $item)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.roadmap.items.toggle', $item)).'">'.($item->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.roadmap.items.destroy', $item)).'">Delete</button>';
                })
                ->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.roadmap.items.index', compact('stages'));
    }

    public function create(Request $request): View
    {
        $stages = $this->stages();
        $stage = $stages->firstWhere('id', $request->integer('stage_id')) ?? $stages->first();
        abort_unless($stage, 404);
        $item = new RoadmapItem([
            'roadmap_stage_id' => $stage->id, 'is_enabled' => true,
            'display_order' => $stage->items()->count() + 1,
        ]);

        return view('admin.roadmap.items.form', compact('item', 'stages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->saveItem($request, new RoadmapItem());

        return to_route('admin.roadmap.items.index')->with('success', 'Roadmap item added.');
    }

    public function edit(RoadmapItem $item): View
    {
        $this->authorizeItem($item);
        $stages = $this->stages();

        return view('admin.roadmap.items.form', compact('item', 'stages'));
    }

    public function update(Request $request, RoadmapItem $item): RedirectResponse
    {
        $this->authorizeItem($item);
        $this->saveItem($request, $item);

        return to_route('admin.roadmap.items.index')->with('success', 'Roadmap item updated.');
    }

    public function destroy(Request $request, RoadmapItem $item): RedirectResponse|JsonResponse
    {
        $this->authorizeItem($item);
        DB::transaction(function () use ($item) {
            $this->lockPage();
            $item->refresh();
            $stageId = $item->roadmap_stage_id;
            $item->delete();
            $this->normalizeOrder($stageId);
        });

        return $request->expectsJson()
            ? response()->json(['message' => 'Roadmap item deleted.'])
            : back()->with('success', 'Roadmap item deleted.');
    }

    public function toggle(Request $request, RoadmapItem $item): RedirectResponse|JsonResponse
    {
        $this->authorizeItem($item);
        DB::transaction(function () use ($item) {
            $this->lockPage();
            $item->refresh();
            $item->update(['is_enabled' => ! $item->is_enabled]);
        });
        $message = $item->is_enabled ? 'Roadmap item enabled.' : 'Roadmap item disabled.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'is_enabled' => $item->is_enabled])
            : back()->with('success', $message);
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'stage_id' => ['required', 'integer', Rule::in($this->stages()->modelKeys())],
            'order' => ['required', 'array', 'min:1', 'max:999'],
            'order.*' => ['required', 'integer', 'distinct'],
        ]);
        DB::transaction(function () use ($data) {
            $this->lockPage();
            $ids = RoadmapItem::where('roadmap_stage_id', $data['stage_id'])->pluck('id')->all();
            $requestedIds = array_map('intval', $data['order']);
            sort($ids);
            $sortedRequestedIds = $requestedIds;
            sort($sortedRequestedIds);
            if ($ids !== $sortedRequestedIds) {
                throw ValidationException::withMessages(['order' => 'Include every item in this stage exactly once.']);
            }
            foreach ($requestedIds as $position => $id) {
                RoadmapItem::whereKey($id)->update(['display_order' => $position + 1]);
            }
        });

        return $request->expectsJson()
            ? response()->json(['message' => 'Roadmap order updated.'])
            : back()->with('success', 'Roadmap order updated.');
    }

    private function saveItem(Request $request, RoadmapItem $item): void
    {
        $data = $request->validate([
            'roadmap_stage_id' => ['required', 'integer', Rule::in($this->stages()->modelKeys())],
            'lead_text' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');
        DB::transaction(function () use ($item, $data) {
            // Serialize item changes through the parent to keep stage orders consistent.
            $this->lockPage();
            if ($item->exists) {
                $item->refresh();
            }
            $oldStageId = $item->roadmap_stage_id;
            $destination = RoadmapItem::where('roadmap_stage_id', $data['roadmap_stage_id'])
                ->when($item->exists, fn ($query) => $query->where('id', '!=', $item->id))
                ->orderBy('display_order')->orderBy('id')->pluck('id')->all();
            if (count($destination) >= 999) {
                throw ValidationException::withMessages(['roadmap_stage_id' => 'This stage already has the maximum number of items.']);
            }
            $item->fill($data)->save();
            array_splice($destination, min($data['display_order'] - 1, count($destination)), 0, [$item->id]);
            foreach ($destination as $position => $id) {
                RoadmapItem::whereKey($id)->update(['display_order' => $position + 1]);
            }
            if ($oldStageId && (int) $oldStageId !== (int) $data['roadmap_stage_id']) {
                $this->normalizeOrder($oldStageId);
            }
        });
    }

    private function stages()
    {
        return RoadmapStage::whereHas('page', fn ($query) => $query->where('page_key', 'our-roadmap'))
            ->orderBy('display_order')->orderBy('id')->get();
    }

    private function lockPage(): void
    {
        RoadmapPage::where('page_key', 'our-roadmap')->lockForUpdate()->firstOrFail();
    }

    private function authorizeItem(RoadmapItem $item): void
    {
        abort_unless($item->stage?->page?->page_key === 'our-roadmap', 404);
    }

    private function normalizeOrder(int $stageId): void
    {
        $ids = RoadmapItem::where('roadmap_stage_id', $stageId)->orderBy('display_order')->orderBy('id')->pluck('id');
        foreach ($ids as $position => $id) {
            RoadmapItem::whereKey($id)->update(['display_order' => $position + 1]);
        }
    }
}
