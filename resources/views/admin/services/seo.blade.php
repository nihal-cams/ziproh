<section>
    <h2 class="admin-form-section-title">Search and social metadata</h2>
    <div class="row g-3">
        @foreach(config('cms_forms.seo') as $name => $definition)
            @include('admin.services.field', array_merge($definition, ['name' => $name, 'value' => $page->seo?->$name]))
        @endforeach
        <div class="col-md-6">
            <label class="form-label" for="robots">Robots <span class="required-indicator" aria-hidden="true">*</span>
            </label>
            <select class="form-select @error('robots') is-invalid @enderror" id="robots" name="robots" required>
                @foreach(['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'] as $robots)
                    <option value="{{ $robots }}" @selected(old('robots', $page->seo?->robots ?: 'index,follow') === $robots)>{{ $robots }}</option>
                @endforeach
            </select>
            @error('robots')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @include('admin.services.image', ['name' => 'og_image', 'label' => 'Social preview image', 'imageKey' => 'og', 'path' => $page->seo?->og_image_path, 'required' => false])
        @if($page->seo?->og_image_path)
            <div class="col-12 form-check ms-2">
                <input class="form-check-input" type="checkbox" id="remove_og_image" name="remove_og_image" value="1">
                <label class="form-check-label" for="remove_og_image">Remove social preview image</label>
            </div>
        @endif
    </div>
</section>
