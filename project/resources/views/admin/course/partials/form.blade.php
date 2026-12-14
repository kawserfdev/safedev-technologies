@php $course = $course ?? null; @endphp
<div class="row">
    <div class="col-md-8">
        <div class="form-group mb-3">
            <label class="font-weight-bold">Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $course->title ?? '') }}" required>
        </div>
        <div class="form-group mb-3">
            <label class="font-weight-bold">Description</label>
            <textarea name="description" class="form-control" rows="6">{{ old('description', $course->description ?? '') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 form-group mb-3">
                <label class="font-weight-bold">Price (৳) *</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01" value="{{ old('price', $course->price ?? 0) }}" required>
                <small class="text-muted">0 = Free course</small>
            </div>
            <div class="col-md-4 form-group mb-3">
                <label class="font-weight-bold">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $course->sort_order ?? 0) }}">
            </div>
            <div class="col-md-4 form-group mb-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="status" value="1" id="course_status" {{ old('status', $course->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label font-weight-bold" for="course_status">Published</label>
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <label class="font-weight-bold">Thumbnail</label>
            @include('admin.partials.media-picker-field', [
                'name' => 'thumbnail',
                'folder' => 'courses',
                'inputClass' => 'form-control',
                'previewUrl' => !empty($course?->thumbnail) ? asset_image('assets/images/courses/'.$course->thumbnail) : null,
            ])
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group mb-3">
            <label class="font-weight-bold">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $course->meta_title ?? '') }}">
        </div>
        <div class="form-group mb-3">
            <label class="font-weight-bold">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="4">{{ old('meta_description', $course->meta_description ?? '') }}</textarea>
        </div>
    </div>
</div>
