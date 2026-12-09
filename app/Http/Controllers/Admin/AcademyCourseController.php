<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyCourse;
use App\Models\ServicePage;
use App\Support\CmsOrder;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class AcademyCourseController extends Controller
{
    public function index(Request $request, DataTables $dataTables): View|JsonResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        $parameters = [];
        if ($request->ajax()) {
            return $dataTables->eloquent(AcademyCourse::where('service_page_id', $page->id))
                ->addColumn('content', fn (AcademyCourse $record) => $record->title)
                ->addColumn('status', fn (AcademyCourse $record) => view('admin.services.status', compact('record'))->render())
                ->addColumn('actions', fn (AcademyCourse $record) => view('admin.services.actions', [
                    'editUrl' => route('admin.academy.courses.edit', $parameters + ['record' => $record]),
                    'toggleUrl' => route('admin.academy.courses.toggle', $parameters + ['record' => $record]),
                    'deleteUrl' => route('admin.academy.courses.destroy', $parameters + ['record' => $record]),
                    'record' => $record,
                ])->render())
                ->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.services.records', [
            'page' => $page, 'title' => 'Academy programmes', 'contentColumn' => 'title',
            'indexUrl' => route('admin.academy.courses.index', $parameters),
            'createUrl' => route('admin.academy.courses.create', $parameters),
            'backUrl' => route('admin.services.edit', 'ziproh-academy'),
        ]);
    }

    public function create(): View
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        $course = $page->courses()->make(['display_order' => $page->courses()->count() + 1, 'is_enabled' => true]);

        return view('admin.services.courses.form', compact('page', 'course'));
    }

    public function edit(AcademyCourse $record): View
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        abort_unless($record->service_page_id === $page->id, 404);
        $course = $record;

        return view('admin.services.courses.form', compact('page', 'course'));
    }

    public function store(Request $request): RedirectResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        $this->saveCourse($request, $page, $page->courses()->make());

        return to_route('admin.academy.courses.index', [])->with('success', 'Programme saved.');
    }

    public function update(Request $request, AcademyCourse $record): RedirectResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        abort_unless($record->service_page_id === $page->id, 404);
        $this->saveCourse($request, $page, $record);

        return to_route('admin.academy.courses.index', [])->with('success', 'Programme saved.');
    }

    public function toggle(Request $request, AcademyCourse $record): JsonResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        abort_unless($record->service_page_id === $page->id, 404);
        DB::transaction(function () use ($page, $record) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            $record->refresh();
            $record->update(['is_enabled' => ! $record->is_enabled]);
        });

        return response()->json(['message' => $record->is_enabled ? 'Programme enabled.' : 'Programme disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(Request $request, AcademyCourse $record): JsonResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        abort_unless($record->service_page_id === $page->id, 404);
        $paths = DB::transaction(function () use ($page, $record) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            $record->refresh();
            $paths = [$record->thumbnail_path, $record->pdf_path];
            $record->delete();
            CmsOrder::normalize(AcademyCourse::where('service_page_id', $page->id));

            return $paths;
        });
        foreach ($paths as $path) {
            OfferServiceUpload::delete($path, 'academy');
        }

        return response()->json(['message' => 'Programme deleted.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $page = ServicePage::forPageKey('ziproh-academy')->firstOrFail();
        $data = $request->validate(['order' => ['required', 'array', 'list', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($page, $data) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(AcademyCourse::where('service_page_id', $page->id), $data['order']);
        });

        return response()->json(['message' => 'Order updated.']);
    }

    private function saveCourse(Request $request, ServicePage $page, AcademyCourse $course): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'thumbnail_alt' => ['required', 'string', 'max:255'],
            'button_text' => ['required', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
            'thumbnail' => OfferServiceValidation::configuredImage('academy_thumbnail', ! $course->exists),
            'pdf' => [$course->exists ? 'nullable' : 'required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
        ]);
        $uploads = new OfferServiceUpload('academy');
        try {
            DB::transaction(function () use ($request, $page, $course, $data, $uploads) {
                ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
                if ($course->exists) {
                    $course->refresh();
                }
                $course->fill(Arr::only($data, ['title', 'tagline', 'thumbnail_alt', 'button_text', 'display_order']));
                $course->is_enabled = $request->boolean('is_enabled');
                $uploads->replace($course, 'thumbnail_path', $request->file('thumbnail'));
                $uploads->replace($course, 'pdf_path', $request->file('pdf'), false, true);
                $course->save();
                CmsOrder::place(AcademyCourse::where('service_page_id', $page->id), $course, $data['display_order']);
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();
    }
}
