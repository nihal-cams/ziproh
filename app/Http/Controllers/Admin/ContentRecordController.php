<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePage;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;

abstract class ContentRecordController extends Controller
{
    abstract protected function context(Request $request): array;

    private function url(array $context, string $action, $record = null): string
    {
        return route($context['route'].'.'.$action, $context['parameters'] + ($record ? ['record' => $record->id] : []));
    }

    public function index(Request $request, DataTables $dataTables)
    {
        $context = $this->context($request);
        $query = (clone $context['relation'])->getQuery()->reorder();
        if ($request->ajax()) {
            return $dataTables->eloquent($query)
                ->addColumn('content', fn ($record) => $context['course'] ? $record->title : $record->text)
                ->addColumn('status', fn ($record) => '<span class="badge rounded-pill '.($record->is_enabled ? 'text-bg-success' : 'text-bg-secondary').'" data-record-status>'.($record->is_enabled ? 'Enabled' : 'Disabled').'</span>')
                ->addColumn('actions', function ($record) use ($context) {
                    return '<a class="btn btn-sm btn-outline-primary" href="'.e($this->url($context, 'edit', $record)).'">Edit</a> '
                        .'<button class="btn btn-sm btn-outline-secondary js-toggle-record" type="button" data-toggle-url="'.e($this->url($context, 'toggle', $record)).'">'.($record->is_enabled ? 'Disable' : 'Enable').'</button> '
                        .'<button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="'.e($this->url($context, 'destroy', $record)).'">Delete</button>';
                })->rawColumns(['status', 'actions'])->make(true);
        }

        return view('admin.services.records', $context + [
            'indexUrl' => $this->url($context, 'index'), 'createUrl' => $this->url($context, 'create'),
        ]);
    }

    public function create(Request $request)
    {
        $context = $this->context($request);
        $record = (clone $context['relation'])->make(['display_order' => (clone $context['relation'])->count() + 1, 'is_enabled' => true]);

        return $this->form($context, $record);
    }

    public function edit(Request $request)
    {
        $context = $this->context($request);

        return $this->form($context, (clone $context['relation'])->findOrFail($request->route('record')));
    }

    private function form(array $context, $record)
    {
        return view('admin.services.record-form', $context + [
            'record' => $record, 'ordered' => true,
            'fields' => $context['course'] ? ['title', 'tagline', 'thumbnail_alt', 'button_text'] : ['text'],
            'action' => $this->url($context, $record->exists ? 'update' : 'store', $record->exists ? $record : null),
            'back' => $this->url($context, 'index'),
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, false);
    }

    public function update(Request $request)
    {
        return $this->save($request, true);
    }

    private function save(Request $request, bool $editing)
    {
        $context = $this->context($request);
        $record = $editing ? (clone $context['relation'])->findOrFail($request->route('record')) : (clone $context['relation'])->make();
        $rules = ['display_order' => ['required', 'integer', 'min:1', 'max:999'], 'is_enabled' => ['nullable', 'boolean']];
        if ($context['course']) {
            foreach (['title', 'tagline', 'thumbnail_alt', 'button_text'] as $field) {
                $rules[$field] = ['required', 'string', 'max:255'];
            }
            $rules['thumbnail'] = OfferServiceValidation::image(910, 682, 200, ! $editing);
            $rules['pdf'] = [$editing ? 'nullable' : 'required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'];
        } else {
            $rules['text'] = ['required', 'string', 'max:2000'];
        }
        $validated = $request->validate($rules);
        OfferServiceUpload::save($context['directory'], function ($replace) use ($request, $context, $record, $validated) {
            ServicePage::whereKey($context['page']->id)->lockForUpdate()->firstOrFail();
            if ($record->exists) {
                $record->refresh();
            }
            $others = (clone $context['relation'])->getQuery()->reorder()->where('id', '!=', $record->id ?? 0)->orderBy('display_order')->orderBy('id')->get();
            if ($others->count() >= 999) {
                throw ValidationException::withMessages(['display_order' => 'This collection has reached its maximum number of records.']);
            }
            $record->fill(collect($validated)->except(['thumbnail', 'pdf', 'display_order'])->all());
            $record->is_enabled = $request->boolean('is_enabled');
            $record->display_order = min((int) $validated['display_order'], $others->count() + 1);
            if ($context['course']) {
                $replace($record, 'thumbnail_path', $request->file('thumbnail'));
                $replace($record, 'pdf_path', $request->file('pdf'), false, true);
            }
            $record->save();
            $others->splice($record->display_order - 1, 0, [$record]);
            foreach ($others as $position => $item) {
                $item->update(['display_order' => $position + 1]);
            }
        });

        return redirect($this->url($context, 'index'))->with('success', 'Record saved.');
    }

    public function toggle(Request $request)
    {
        $context = $this->context($request);
        $record = DB::transaction(function () use ($context, $request) {
            ServicePage::whereKey($context['page']->id)->lockForUpdate()->firstOrFail();
            $record = (clone $context['relation'])->findOrFail($request->route('record'));
            $record->update(['is_enabled' => ! $record->is_enabled]);

            return $record;
        });

        return response()->json(['message' => $record->is_enabled ? 'Record enabled.' : 'Record disabled.', 'is_enabled' => $record->is_enabled]);
    }

    public function destroy(Request $request)
    {
        $context = $this->context($request);
        $paths = DB::transaction(function () use ($context, $request) {
            ServicePage::whereKey($context['page']->id)->lockForUpdate()->firstOrFail();
            $record = (clone $context['relation'])->findOrFail($request->route('record'));
            $paths = $context['course'] ? [$record->thumbnail_path, $record->pdf_path] : [];
            $record->delete();
            foreach ((clone $context['relation'])->getQuery()->reorder()->orderBy('display_order')->orderBy('id')->get() as $position => $item) {
                $item->update(['display_order' => $position + 1]);
            }

            return $paths;
        });
        foreach ($paths as $path) {
            OfferServiceUpload::delete($path, $context['directory']);
        }

        return response()->json(['message' => 'Record deleted.']);
    }

    public function reorder(Request $request)
    {
        $context = $this->context($request);
        $validated = $request->validate(['order' => ['required', 'array', 'list', 'max:999'], 'order.*' => ['required', 'integer', 'distinct']]);
        DB::transaction(function () use ($context, $validated) {
            ServicePage::whereKey($context['page']->id)->lockForUpdate()->firstOrFail();
            $ids = (clone $context['relation'])->pluck('id')->sort()->values()->all();
            $order = array_map('intval', $validated['order']);
            $sorted = $order;
            sort($sorted);
            if ($sorted !== $ids) {
                throw ValidationException::withMessages(['order' => 'Submit every record in this collection exactly once.']);
            }
            foreach ($order as $position => $id) {
                (clone $context['relation'])->getRelated()->newQuery()->whereKey($id)->update(['display_order' => $position + 1]);
            }
        });

        return response()->json(['message' => 'Order updated.']);
    }
}
