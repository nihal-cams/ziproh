@foreach($fields as $name => $definition)
    @if($definition['type'] === 'image')
        @include('admin.services.image', ['name' => $name, 'label' => $definition['label'], 'imageKey' => $definition['image'], 'path' => $record->{$definition['path']}, 'required' => $definition['required']])
    @elseif($definition['type'] === 'enquiry')
        @include('admin.services.enquiry-destination')
    @else
        @include('admin.services.field', array_merge($definition, ['name' => $name, 'value' => $record->$name]))
    @endif
@endforeach
