<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\AboutWorkingPrinciple;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AboutWorkingPrincipleController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = AboutWorkingPrinciple::query()->select([
                'id',
                'title',
                'description',
                'display_order',
                'is_enabled',
            ])->orderBy('display_order')->orderBy('id');

            return $dataTables->eloquent($query)
                ->addColumn('content', fn (AboutWorkingPrinciple $record) => e($record->title))
                ->addColumn('status', fn (AboutWorkingPrinciple $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (AboutWorkingPrinciple $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.about.working-principles.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.about.working-principles.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.about.working-principles.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.about.working-principles.index');
    }

    public function create(): View
    {
        $record = new AboutWorkingPrinciple(['is_enabled' => true, 'display_order' => min(999, (AboutWorkingPrinciple::max('display_order') ?? 0) + 1)]);

        return view('admin.about.working-principles.form', compact('record'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new AboutWorkingPrinciple);

        return to_route('admin.about.working-principles.index')->with('success', 'Record added.');
    }

    public function edit(AboutWorkingPrinciple $record): View
    {
        return view('admin.about.working-principles.form', compact('record'));
    }

    public function update(Request $request, AboutWorkingPrinciple $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.about.working-principles.index')->with('success', 'Record updated.');
    }

    public function toggle(AboutWorkingPrinciple $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = AboutWorkingPrinciple::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(AboutWorkingPrinciple $record): JsonResponse
    {

        DB::transaction(function () use ($record) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            $record->delete();
            CmsOrder::normalize(AboutWorkingPrinciple::query());
        });

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:about_working_principles,id']]);
        DB::transaction(function () use ($data) {
            AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(AboutWorkingPrinciple::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function save(Request $request, AboutWorkingPrinciple $record): void
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ], [
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $record) {
                $page = AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
                if ($record->exists) {
                    $record->setRawAttributes(AboutWorkingPrinciple::whereKey($record)->lockForUpdate()->firstOrFail()->getAttributes(), true);
                }
                $record->fill(collect($validated)->only([
                    'title',
                    'description',
                ])->all());
                $record->about_page_id = $page->id;
                $record->is_enabled = $request->boolean('is_enabled');
                $record->save();
                CmsOrder::place(AboutWorkingPrinciple::query(), $record, $validated['display_order']);
            });
        } catch (\Throwable $exception) {

            throw $exception;
        }

    }
}
