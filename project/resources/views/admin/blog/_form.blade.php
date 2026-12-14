@csrf
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Title') }} *</h4></div>
    <div class="col-lg-8"><input type="text" class="form-control" name="title" value="{{ old('title', $data->title) }}" required></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Slug (URL)') }}</h4></div>
    <div class="col-lg-8">
        <input type="text" class="form-control" name="slug" value="{{ old('slug', $data->slug) }}" placeholder="{{ __('Leave empty to generate from title') }}">
    </div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Categories') }}</h4></div>
    <div class="col-lg-8">
        <input type="text" class="form-control" name="categories" value="{{ old('categories', $data->categories) }}" placeholder="Finance, Workplace">
        <small class="text-muted">{{ __('Separate with commas') }}</small>
    </div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Featured Image') }} {{ $data->exists ? '' : '*' }}</h4></div>
    <div class="col-lg-8">
        @if($data->image)
            <img src="{{ $data->image_url }}" alt="" style="max-height:120px;border-radius:8px;margin-bottom:8px;display:block">
        @endif
        @include('admin.partials.media-picker-field', [
            'name' => 'image',
            'required' => ! $data->exists,
            'folder' => 'blog',
            'inputClass' => 'form-control',
            'previewUrl' => $data->image ? $data->image_url : null,
        ])
    </div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Short Description') }}</h4></div>
    <div class="col-lg-8"><textarea class="form-control" name="excerpt" rows="3" maxlength="500">{{ old('excerpt', $data->excerpt) }}</textarea></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Content') }}</h4></div>
    <div class="col-lg-8"><textarea class="nic-edit" name="content" style="width:100%;min-height:320px">{{ old('content', $data->content) }}</textarea></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Author Name') }}</h4></div>
    <div class="col-lg-8">
        <div style="display:flex;align-items:center;gap:12px">
            <img src="{{ $data->exists ? $data->author_photo_url : (auth('admin')->user()?->photo ? asset_image('assets/images/admin/' . auth('admin')->user()->photo) : asset_image('assets/images/noimage.png')) }}" alt="" style="width:46px;height:46px;border-radius:50%;object-fit:cover;flex-shrink:0">
            <input type="text" class="form-control" name="author" value="{{ old('author', $data->author ?: auth('admin')->user()?->name) }}">
        </div>
        <small class="text-muted">{{ __('The admin profile photo is used as the author image.') }}</small>
    </div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Publish Date') }}</h4></div>
    <div class="col-lg-8"><input type="datetime-local" class="form-control" name="published_at" value="{{ old('published_at', optional($data->published_at)->format('Y-m-d\TH:i')) }}"></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Meta Title') }}</h4></div>
    <div class="col-lg-8"><input type="text" class="form-control" name="meta_title" value="{{ old('meta_title', $data->meta_title) }}"></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Meta Description') }}</h4></div>
    <div class="col-lg-8"><textarea class="form-control" name="meta_description" rows="2" maxlength="500">{{ old('meta_description', $data->meta_description) }}</textarea></div>
</div>
<div class="row mb-4">
    <div class="col-lg-3 text-right"><h4 class="heading">{{ __('Status') }}</h4></div>
    <div class="col-lg-8">
        <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer">
            <input type="checkbox" name="status" value="1" {{ old('status', $data->status) ? 'checked' : '' }}> {{ __('Published (visible on website)') }}
        </label>
    </div>
</div>
<div class="row mt-4">
    <div class="col-lg-3"></div>
    <div class="col-lg-8"><button class="addProductSubmit-btn w-100" type="submit">{{ __('SAVE POST') }}</button></div>
</div>
