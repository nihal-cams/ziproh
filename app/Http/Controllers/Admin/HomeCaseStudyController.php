<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\HomeCaseStudy;
use App\Models\HomePage;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class HomeCaseStudyController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = HomeCaseStudy::query()->leftJoin('case_studies', 'case_studies.id', '=', 'home_case_studies.case_study_id')
                ->select('home_case_studies.*', 'case_studies.title as study_title');

            return $dataTables->eloquent($query)
                ->orderColumn('display_order', 'home_case_studies.display_order $1')
                ->addColumn('content', fn (HomeCaseStudy $record) => e($record->study_title ?? $record->title))
                ->addColumn('status', fn (HomeCaseStudy $record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function (HomeCaseStudy $record): string {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('admin.home.case-studies.edit', $record)).'">Edit</a> '
                        .'<button type="button" class="btn btn-sm btn-outline-secondary js-toggle-record" data-toggle-url="'.e(route('admin.home.case-studies.toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button type="button" class="btn btn-sm btn-outline-danger js-delete-record" data-delete-url="'.e(route('admin.home.case-studies.destroy', $record)).'">Delete</button>';
                })
                ->rawColumns(['content', 'status', 'actions'])
                ->make(true);
        }

        return view('admin.home.case-studies.index');
    }

    public function create(): View
    {
        $record = new HomeCaseStudy(['is_enabled' => true, 'display_order' => min(999, (HomeCaseStudy::max('display_order') ?? 0) + 1)]);

        return $this->form($record);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new HomeCaseStudy);

        return to_route('admin.home.case-studies.index')->with('success', 'Record added.');
    }

    public function edit(HomeCaseStudy $record): View
    {
        return $this->form($record);
    }

    public function update(Request $request, HomeCaseStudy $record): RedirectResponse
    {
        $this->save($request, $record);

        return to_route('admin.home.case-studies.index')->with('success', 'Record updated.');
    }

    public function toggle(HomeCaseStudy $record): JsonResponse
    {
        DB::transaction(function () use ($record) {
            $locked = HomeCaseStudy::whereKey($record)->lockForUpdate()->firstOrFail();
            $locked->update(['is_enabled' => ! $locked->is_enabled]);
            $record->setRawAttributes($locked->getAttributes(), true);
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(HomeCaseStudy $record): JsonResponse
    {

        DB::transaction(function () use ($record) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            $record->delete();
            CmsOrder::normalize(HomeCaseStudy::query());
        });

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate(['order' => ['required', 'array'], 'order.*' => ['required', 'integer', 'distinct', 'exists:home_case_studies,id']]);
        DB::transaction(function () use ($data) {
            HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(HomeCaseStudy::query(), $data['order']);
        });

        return response()->json(['message' => 'Display order saved.']);
    }

    private function form(HomeCaseStudy $record): View
    {
        $studies = CaseStudy::orderBy('title')->get(['id', 'title', 'is_enabled']);

        return view('admin.home.case-studies.form', compact('record', 'studies'));
    }

    private function save(Request $request, HomeCaseStudy $record): void
    {
        $validated = $request->validate([
            'number_label' => ['required', 'string', 'max:255'],
            'case_study_id' => ['required', 'integer', 'exists:case_studies,id'],
            'button_text' => ['required', 'string', 'max:255'],
            'style_variant' => ['required', Rule::in([
                'default',
                'blue',
            ])],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $record) {
            CaseStudy::whereKey($validated['case_study_id'])->lockForUpdate()->firstOrFail();
            $home = HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
            if ($home->caseStudies()->where('case_study_id', $validated['case_study_id'])
                ->when($record->exists, fn ($query) => $query->whereKeyNot($record->id))->exists()) {
                throw ValidationException::withMessages(['case_study_id' => 'This study already has a Home preview.']);
            }
            if ($record->exists) {
                $record->refresh();
            }
            $record->fill($validated);
            $record->home_page_id = $home->id;
            $record->save();
            CmsOrder::place($home->caseStudies()->getQuery(), $record, $validated['display_order']);
        });
    }
}
