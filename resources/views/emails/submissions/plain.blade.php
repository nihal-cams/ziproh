ZIPROH | {!! $heading !!}
Reference: {!! $reference !!}

@foreach($fields as $field => $value)
{!! str($field)->headline() !!}: {!! is_bool($value) ? ($value ? 'Yes' : 'No') : $value !!}
@endforeach
