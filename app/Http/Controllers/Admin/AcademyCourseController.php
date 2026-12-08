<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class AcademyCourseController extends ContentRecordController
{
    protected function context(Request $request): array
    {
        $page = ServiceSectionController::page('ziproh-academy');

        return ['page' => $page, 'title' => 'Academy programmes', 'course' => true, 'directory' => 'academy',
            'relation' => $page->courses(), 'route' => 'admin.academy.courses', 'parameters' => [],
            'backUrl' => route('admin.services.edit', 'ziproh-academy')];
    }
}
