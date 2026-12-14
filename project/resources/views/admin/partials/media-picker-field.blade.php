@php
    $field = $name ?? 'photo';
    $libraryField = $libraryName ?? ('library_' . $field);
    $required = (bool) ($required ?? false);
    $folder = $folder ?? '';
    $previewUrl = $previewUrl ?? null;
    $inputClass = $inputClass ?? 'input-field';
    $accept = $accept ?? 'image/*';
    $hint = $hint ?? null;
    $oldLibrary = old($libraryField);
@endphp
<div class="media-picker-field" data-folder="{{ $folder }}">
    <input type="hidden" name="{{ $libraryField }}" value="{{ $oldLibrary }}" class="js-media-library-path">
    <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
        <input type="file"
               name="{{ $field }}"
               class="{{ $inputClass }} js-media-file mb-0"
               accept="{{ $accept }}"
               @if($required && !$oldLibrary && !$previewUrl) required @endif
               style="flex:1; min-width:160px;">
        <button type="button" class="btn btn-outline-primary btn-sm js-open-media-picker" data-folder="{{ $folder }}">
            <i class="fas fa-images"></i> {{ __('Browse library') }}
        </button>
    </div>
    <div class="js-media-preview mt-2" @if(!($previewUrl || $oldLibrary)) style="display:none" @endif>
        <img src="{{ $previewUrl }}" alt="" class="js-media-preview-img rounded border" style="max-height:120px;{{ $previewUrl ? '' : 'display:none' }}">
        <button type="button" class="btn btn-link btn-sm text-danger js-clear-media-pick p-0 ml-1">{{ __('Clear library selection') }}</button>
    </div>
    @if($hint)
        <small class="text-muted d-block mt-1">{{ $hint }}</small>
    @endif
</div>
