@csrf
@once
    @push('submission-modals')
        @include('partials.front.submission-success-modal')
    @endpush
@endonce
<input type="hidden" name="submission_key" value="{{ $submissionKey }}">
<input type="hidden" name="submission_signature" value="{{ $submissionSignature }}">
@if(session('submission_receipt'))<div role="status" class="form-status show ok" data-submission-receipt data-notification-status="{{ session('submission_notification_status') }}">{{ session('submission_receipt') }}</div>@endif
@if($errors->any())
    <div role="alert" class="form-status show err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
