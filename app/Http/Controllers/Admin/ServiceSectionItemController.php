<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePage;
use App\Models\ServiceSection;
use App\Models\ServiceSectionItem;
use App\Support\CmsOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class ServiceSectionItemController extends Controller
{
    public function index(Request $request, DataTables $dataTables, string $pageKey, ServiceSection $section): View|JsonResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        $parameters = ['pageKey' => $pageKey, 'section' => $section];
        if ($request->ajax()) {
            return $dataTables->eloquent(ServiceSectionItem::where('service_section_id', $section->id))
                ->addColumn('content', fn (ServiceSectionItem $record) => $record->text)
                ->addColumn('status', fn (ServiceSectionItem $record) => view('admin.services.status', compact('record'))->render())
                ->addColumn('actions', fn (ServiceSectionItem $record) => view('admin.services.actions', [
                    'editUrl' => route('admin.services.items.edit', $parameters + ['record' => $record]),
                    'toggleUrl' => route('admin.services.items.toggle', $parameters + ['record' => $record]),
                    'deleteUrl' => route('admin.services.items.destroy', $parameters + ['record' => $record]),
                    'record' => $record,
                ])->render())
                ->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.services.records', [
            'page' => $page, 'title' => $section->heading.' items', 'contentColumn' => 'text',
            'indexUrl' => route('admin.services.items.index', $parameters),
            'createUrl' => route('admin.services.items.create', $parameters),
            'backUrl' => route('admin.services.sections.index', $pageKey),
        ]);
    }

    public function create(string $pageKey, ServiceSection $section): View
    {
        $page = $this->pageForSection($pageKey, $section);
        $item = $section->items()->make(['display_order' => $section->items()->count() + 1, 'is_enabled' => true]);

        return view('admin.services.items.form', compact('page', 'section', 'item'));
    }

    public function edit(string $pageKey, ServiceSection $section, ServiceSectionItem $record): View
    {
        $page = $this->pageForSection($pageKey, $section);
        abort_unless($record->service_section_id === $section->id, 404);
        $item = $record;

        return view('admin.services.items.form', compact('page', 'section', 'item'));
    }

    public function store(Request $request, string $pageKey, ServiceSection $section): RedirectResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        $this->saveItem($request, $page, $section, $section->items()->make());

        return to_route('admin.services.items.index', ['pageKey' => $pageKey, 'section' => $section])->with('success', 'Checklist item saved.');
    }

    public function update(Request $request, string $pageKey, ServiceSection $section, ServiceSectionItem $record): RedirectResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        abort_unless($record->service_section_id === $section->id, 404);
        $this->saveItem($request, $page, $section, $record);

        return to_route('admin.services.items.index', ['pageKey' => $pageKey, 'section' => $section])->with('success', 'Checklist item saved.');
    }

    public function toggle(Request $request, string $pageKey, ServiceSection $section, ServiceSectionItem $record): JsonResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        abort_unless($record->service_section_id === $section->id, 404);
        DB::transaction(function () use ($page, $record) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            $record->refresh();
            $record->update(['is_enabled' => ! $record->is_enabled]);
        });

        return response()->json(['message' => $record->is_enabled ? 'Checklist item enabled.' : 'Checklist item disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(Request $request, string $pageKey, ServiceSection $section, ServiceSectionItem $record): JsonResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        abort_unless($record->service_section_id === $section->id, 404);
        DB::transaction(function () use ($page, $section, $record) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            $record->refresh();

            $record->delete();
            CmsOrder::normalize(ServiceSectionItem::where('service_section_id', $section->id));

        });

        return response()->json(['message' => 'Checklist item deleted.']);
    }

    public function reorder(Request $request, string $pageKey, ServiceSection $section): JsonResponse
    {
        $page = $this->pageForSection($pageKey, $section);
        $data = $request->validate(['order' => ['required', 'array', 'list', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($page, $section, $data) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            CmsOrder::reorder(ServiceSectionItem::where('service_section_id', $section->id), $data['order']);
        });

        return response()->json(['message' => 'Order updated.']);
    }

    private function saveItem(Request $request, ServicePage $page, ServiceSection $section, ServiceSectionItem $item): void
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
        DB::transaction(function () use ($request, $page, $section, $item, $data) {
            ServicePage::whereKey($page->id)->lockForUpdate()->firstOrFail();
            if ($item->exists) {
                $item->refresh();
            }
            $item->fill($data);
            $item->is_enabled = $request->boolean('is_enabled');
            $item->save();
            CmsOrder::place(ServiceSectionItem::where('service_section_id', $section->id), $item, $data['display_order']);
        });
    }

    private function pageForSection(string $pageKey, ServiceSection $section): ServicePage
    {
        $page = ServicePage::forPageKey($pageKey)->firstOrFail();
        abort_unless($section->service_page_id === $page->id, 404);
        abort_unless(config("offer_services.{$pageKey}.sections.{$section->section_key}.checklist"), 404);

        return $page;
    }
}
