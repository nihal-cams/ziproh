<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class SubmissionController extends Controller
{
    public function index(Request $request, DataTables $tables, string $type)
    {
        $definition = config("contact_careers.$type");
        abort_unless(isset($definition['model']), 404);
        $model = 'App\\Models\\'.$definition['model'];
        app(\App\Support\SubmissionNotificationMonitor::class)->check($type);
        $subject = match ($type) {
            'contact' => 'help_with', 'join-community' => 'interest', 'partner-with-ziproh' => 'partnership_type',
            'career-application' => 'area', 'become-associate' => 'specialisms',
        };
        $name = in_array($type, ['career-application', 'become-associate']) ? 'full_name' : 'name';
        if ($request->ajax()) {
            $request->validate(['from' => ['nullable', 'date_format:Y-m-d'], 'to' => ['nullable', 'date_format:Y-m-d'],
                'delivery' => ['nullable', Rule::in(['processing', 'sent', 'failed'])]]);
            $query = $model::query()->select(['id', 'created_at', 'reference', $subject, $name, 'email', 'notification_status'])
                ->when($request->filled('from'), fn ($q) => $q->where('created_at', '>=', CarbonImmutable::parse($request->input('from'), 'Europe/London')->startOfDay()->utc()))
                ->when($request->filled('to'), fn ($q) => $q->where('created_at', '<', CarbonImmutable::parse($request->input('to'), 'Europe/London')->startOfDay()->addDay()->utc()))
                ->when($request->filled('delivery'), fn ($q) => $q->where('notification_status', $request->input('delivery')));

            return $tables->eloquent($query)->editColumn('created_at', fn ($r) => $r->created_at->copy()->timezone('Europe/London')->format('d M Y, h:i A'))
                ->editColumn('notification_status', function ($record) {
                    $colour = match ($record->notification_status) {
                        'sent' => 'success',
                        'failed' => 'danger',
                        'processing' => 'primary',
                        default => 'secondary',
                    };

                    return '<span class="badge rounded-pill text-bg-'.$colour.' submission-status">'.e(ucfirst($record->notification_status ?? 'Unknown')).'</span>';
                })
                ->addColumn('actions', fn ($r) => view('admin.submissions.actions', ['record' => $r, 'type' => $type])->render())
                ->rawColumns(['notification_status', 'actions'])->make(true);
        }

        return view('admin.submissions.index', compact('definition', 'type', 'name', 'subject'));
    }

    public function show(string $type, int $record)
    {
        $definition = config("contact_careers.$type");
        abort_unless(isset($definition['model']), 404);
        $model = 'App\\Models\\'.$definition['model'];
        $submission = $model::findOrFail($record);
        $fields = $submission->makeHidden(['id', 'submission_key'])->toArray();
        foreach (['created_at', 'updated_at', 'accepted_at', 'notification_attempted_at', 'notification_sent_at'] as $field) {
            if (isset($fields[$field])) {
                $fields[$field] = $submission->$field->timezone('Europe/London')->format('d M Y, h:i A');
            }
        }

        return view('admin.submissions.show', compact('definition','type','fields'));
    }

    public function destroy(string $type, int $record): JsonResponse
    {
        $definition = config("contact_careers.$type");
        abort_unless(isset($definition['model']), 404);
        $model = 'App\\Models\\'.$definition['model'];
        $submission = $model::findOrFail($record);
        abort_unless($submission->delete(), 500, 'Unable to delete this submission. Please try again.');

        return response()->json(['message' => 'Submission deleted successfully.']);
    }
}
