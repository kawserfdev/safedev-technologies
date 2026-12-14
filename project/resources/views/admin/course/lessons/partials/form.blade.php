@php $lesson = $lesson ?? null; @endphp
<div class="form-group mb-3">
    <label class="font-weight-bold">Lesson Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title ?? '') }}" required>
</div>
<div class="form-group mb-3">
    <label class="font-weight-bold">YouTube Video URL</label>
    <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $lesson->video_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
</div>
<div class="form-group mb-3">
    <label class="font-weight-bold">Content / Notes</label>
    <textarea name="content" class="form-control" rows="8">{{ old('content', $lesson->content ?? '') }}</textarea>
</div>
<div class="row">
    <div class="col-md-4 form-group mb-3">
        <label class="font-weight-bold">Duration (minutes)</label>
        <input type="number" name="duration_minutes" class="form-control" min="0" value="{{ old('duration_minutes', $lesson->duration_minutes ?? 0) }}">
    </div>
    <div class="col-md-4 form-group mb-3">
        <label class="font-weight-bold">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $lesson->sort_order ?? 0) }}">
    </div>
    <div class="col-md-4 form-group mb-3 d-flex align-items-end gap-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_preview" value="1" id="is_preview" {{ old('is_preview', $lesson->is_preview ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_preview">Free Preview</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="status" value="1" id="lesson_status" {{ old('status', $lesson->status ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="lesson_status">Active</label>
        </div>
    </div>
</div>
