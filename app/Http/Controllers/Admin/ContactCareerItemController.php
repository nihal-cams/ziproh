<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactCareerPage;
use App\Support\CmsOrder;
use App\Support\OfferServiceValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class ContactCareerItemController extends Controller
{
    private function page(string $key): ContactCareerPage
    {
        abort_if($key === 'career-application', 404);

        return ContactCareerPage::where('page_key', $key)->firstOrFail();
    }

    private function records(ContactCareerPage $page)
    {
        return $page->page_key === 'careers' ? $page->vacancies() : $page->items();
    }

    private function fields(string $key): array
    {
        return match ($key) {
            'careers' => ['title', 'reference', 'organisation', 'location', 'employment_type', 'salary', 'description_heading', 'description', 'responsibilities_heading', 'responsibilities', 'qualifications_heading', 'qualifications', 'information_heading', 'additional_information', 'apply_button'],
            'contact' => ['title', 'description', 'button_url', 'button_text'],
            default => ['title'],
        };
    }

    public function index(Request $request, DataTables $tables, string $pageKey)
    {
        $page = $this->page($pageKey);
        if ($request->ajax()) {
            return $tables->eloquent($this->records($page)->getQuery()->reorder())
                ->addColumn('content', fn ($record) => $record->title)
                ->addColumn('status', fn ($record) => view('admin.services.status', compact('record'))->render())
                ->addColumn('actions', fn ($record) => view('admin.services.actions', [
                    'record' => $record, 'editUrl' => route('admin.contact-content.edit', [$pageKey, $record]),
                    'toggleUrl' => route('admin.contact-content.toggle', [$pageKey, $record]),
                    'deleteUrl' => route('admin.contact-content.destroy', [$pageKey, $record]),
                ])->render())->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.services.records', [
            'page' => $page, 'title' => $pageKey === 'careers' ? 'Vacancies' : 'Section items',
            'contentColumn' => 'title', 'indexUrl' => route('admin.contact-content.index', $pageKey),
            'createUrl' => route('admin.contact-content.create', $pageKey), 'backUrl' => route('admin.contact-pages.edit', $pageKey),
        ]);
    }

    public function form(string $pageKey, ?int $record = null)
    {
        $page = $this->page($pageKey);
        $records = $this->records($page);
        $item = $record ? $records->findOrFail($record) : $records->make(['is_enabled' => true, 'display_order' => $records->count() + 1]);
        $fields = $this->fields($pageKey);

        return view('admin.contact.item', compact('page', 'item', 'fields'));
    }

    public function save(Request $request, string $pageKey, ?int $record = null)
    {
        $page = $this->page($pageKey);
        $fields = $this->fields($pageKey);
        $rules = ['display_order' => ['required', 'integer', 'between:1,999'], 'is_enabled' => ['required', 'boolean']];
        foreach ($fields as $field) {
            $rules[$field] = $field === 'button_url' ? OfferServiceValidation::destination()
                : ['required', 'string', in_array($field, ['description', 'responsibilities', 'qualifications', 'additional_information']) ? 'max:20000' : 'max:255'];
        }
        if ($pageKey === 'careers') {
            foreach (['description_heading', 'responsibilities_heading', 'qualifications_heading', 'information_heading', 'apply_button'] as $field) {
                $rules[$field] = ['required', 'string', 'max:5000'];
            }
            $destinations = array_map(fn ($role) => '/career-application?role='.$role, array_keys(config('career_roles')));
            $rules['apply_destination'] = ['required', Rule::in([...$destinations, 'other'])];
            $rules['apply_custom_url'] = array_merge(['exclude_unless:apply_destination,other'], OfferServiceValidation::destination());
        }
        $data = $request->validate($rules, [
            'apply_custom_url.required' => 'Enter a custom destination when Other is selected.',
        ], ['apply_destination' => 'apply button destination', 'apply_custom_url' => 'custom apply destination']);
        if ($pageKey === 'careers') {
            $data['apply_button_url'] = $data['apply_destination'] === 'other' ? $data['apply_custom_url'] : $data['apply_destination'];
            unset($data['apply_destination'], $data['apply_custom_url']);
        }
        DB::transaction(function () use ($page, $data, $record) {
            ContactCareerPage::whereKey($page)->lockForUpdate()->firstOrFail();
            $records = $this->records($page);
            $item = $record ? $records->findOrFail($record) : $records->make();
            $item->fill($data)->save();
            CmsOrder::place($records->getQuery(), $item, $data['display_order']);
        });

        return to_route('admin.contact-content.index', $pageKey)->with('success', 'Record saved.');
    }

    public function toggle(string $pageKey, int $record)
    {
        $enabled = DB::transaction(function () use ($pageKey, $record) {
            $page = $this->page($pageKey);
            ContactCareerPage::whereKey($page)->lockForUpdate()->firstOrFail();
            $item = $this->records($page)->findOrFail($record);
            $item->update(['is_enabled' => ! $item->is_enabled]);

            return (bool) $item->is_enabled;
        });

        return response()->json(['message' => 'Visibility updated.', 'is_enabled' => $enabled]);
    }

    public function destroy(string $pageKey, int $record)
    {
        DB::transaction(function () use ($pageKey, $record) {
            $page = $this->page($pageKey);
            ContactCareerPage::whereKey($page)->lockForUpdate()->firstOrFail();
            $records = $this->records($page);
            $records->findOrFail($record)->delete();
            CmsOrder::normalize($records->getQuery());
        });

        return response()->json(['message' => 'Record deleted.']);
    }
}
