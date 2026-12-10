@foreach($groups as $heading => $fields)
    <section>
        <h2 class="admin-form-section-title">{{ $heading }}</h2>
        <div class="row g-3">
            @foreach($fields as $name => $field)
                @if($field['type'] === 'image')
                    @include('admin.services.image', ['name' => $name, 'label' => $field['label'], 'imageKey' => $field['imageKey'], 'path' => $name === 'hero_image' ? $record->hero_image_path : $record->image_path, 'required' => $name === 'image' && !$record->exists])
                @elseif($field['type'] === 'category')
                    <div class="col-md-6">
                        <label class="form-label" for="insight_category_id">Category <span class="required-indicator" aria-hidden="true">*</span></label>
                        <select class="form-select @error('insight_category_id') is-invalid @enderror" id="insight_category_id" name="insight_category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('insight_category_id', $record->insight_category_id) === (string) $category->id)>{{ $category->name }}{{ !$category->is_enabled ? ' (disabled)' : '' }}</option>
                            @endforeach
                        </select>
                        @error('insight_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @else
                    @include('admin.services.field', array_merge($field, ['name' => $name, 'value' => $name === 'display_date' ? $record->display_date?->format('Y-m-d') : $record->$name]))
                @endif
            @endforeach
        </div>
        @if(isset($sectionSwitches[$heading]))
            <div class="mt-3">@include('admin.insights.switch', $sectionSwitches[$heading] + ['record' => $record])</div>
        @endif
    </section>
@endforeach
