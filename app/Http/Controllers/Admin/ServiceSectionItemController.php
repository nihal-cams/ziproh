<?php

namespace App\Http\Controllers\Admin;

use App\Models\ServiceSection;
use Illuminate\Http\Request;

class ServiceSectionItemController extends ContentRecordController
{
    protected function context(Request $request): array
    {
        $pageKey = $request->route('pageKey');
        $section = ServiceSection::findOrFail($request->route('section'));
        [$page, $definition] = ServiceSectionController::section($pageKey, $section);
        abort_unless($definition['checklist'], 404);

        return ['page' => $page, 'title' => $section->heading.' items', 'course' => false,
            'directory' => config("offer_services.{$pageKey}.directory"), 'relation' => $section->items(),
            'route' => 'admin.services.items', 'parameters' => ['pageKey' => $pageKey, 'section' => $section->id],
            'backUrl' => route('admin.services.sections.index', $pageKey)];
    }
}
