<!doctype html>
<html lang="en"><body style="font-family:Arial,sans-serif;color:#182d43">
<header style="padding:20px;background:#174b86;color:white"><strong>ZIPROH</strong></header>
<h1>{{ $heading }}</h1><p>Submission reference {{ $reference }}</p>
<dl>@foreach($fields as $field => $value)
    <dt><strong>{{ str($field)->headline() }}</strong></dt><dd style="white-space:pre-line">{{ is_bool($value) ? ($value ? 'Yes' : 'No') : $value }}</dd>
@endforeach</dl></body></html>
