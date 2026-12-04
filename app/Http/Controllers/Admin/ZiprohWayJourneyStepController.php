<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZiprohWayJourneyStep;
use App\Models\ZiprohWayPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ZiprohWayJourneyStepController extends Controller
{
    public function index(Request $request, DataTables $dataTables)
    {
        $query = ZiprohWayJourneyStep::query()
            ->select(['id', 'phase_label', 'title', 'description', 'display_order', 'is_enabled', 'created_at'])
            ->orderBy('display_order')
            ->orderBy('id');

        if ($request->ajax()) {
            return $dataTables->eloquent($query)
                ->addColumn('status', fn (ZiprohWayJourneyStep $step) => '<span class="badge rounded-pill '.($step->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($step->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (ZiprohWayJourneyStep $step): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.route('admin.ziproh-way.steps.edit', $step).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.ziproh-way.steps.toggle', $step)).'" aria-label="'.($step->is_enabled ? 'Disable' : 'Enable').' journey step">'.($step->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.ziproh-way.steps.destroy', $step)).'" data-delete-label="journey step">Delete</button>';
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('admin.ziproh-way.steps.index');
    }

    public function create(): View
    {
        $step = new ZiprohWayJourneyStep(['is_enabled' => true, 'display_order' => (ZiprohWayJourneyStep::max('display_order') ?? 0) + 1]);
        return view('admin.ziproh-way.steps.form', compact('step'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['ziproh_way_page_id'] = ZiprohWayPage::where('page_key', 'the-ziproh-way')->value('id');
        $data['is_enabled'] = $request->boolean('is_enabled');
        ZiprohWayJourneyStep::create($data);
        return to_route('admin.ziproh-way.steps.index')->with('success', 'Journey step added.');
    }

    public function edit(ZiprohWayJourneyStep $step): View
    {
        return view('admin.ziproh-way.steps.form', compact('step'));
    }

    public function update(Request $request, ZiprohWayJourneyStep $step): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_enabled'] = $request->boolean('is_enabled');
        $step->update($data);
        return to_route('admin.ziproh-way.steps.index')->with('success', 'Journey step updated.');
    }

    public function destroy(Request $request, ZiprohWayJourneyStep $step): RedirectResponse|JsonResponse
    {
        $step->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Journey step deleted.']);
        }

        return back()->with('success', 'Journey step deleted.');
    }

    public function toggle(Request $request, ZiprohWayJourneyStep $step): RedirectResponse|JsonResponse
    {
        $step->update(['is_enabled' => !$step->is_enabled]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $step->is_enabled ? 'Journey step enabled.' : 'Journey step disabled.',
                'is_enabled' => $step->is_enabled,
            ]);
        }

        return back()->with('success', $step->is_enabled ? 'Journey step enabled.' : 'Journey step disabled.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:ziproh_way_journey_steps,id']]);
        DB::transaction(function () use ($data) {
            foreach ($data['order'] as $position => $id) {
                ZiprohWayJourneyStep::whereKey($id)->update(['display_order' => $position + 1]);
            }
        });
        return back()->with('success', 'Journey order saved.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'phase_label' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
    }
}
