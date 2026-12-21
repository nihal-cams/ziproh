@csrf
<input type="hidden" name="submission_key" value="{{ $submissionKey }}">
<input type="hidden" name="submission_signature" value="{{ $submissionSignature }}">
<div hidden aria-hidden="true"><label>Leave empty<input name="website_check" tabindex="-1" autocomplete="off"></label></div>
@if(session('submission_receipt'))<div role="status" class="form-status show ok">{{ session('submission_receipt') }}</div>@endif
@if($errors->any())
    <div role="alert" class="form-status show err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
@endif
