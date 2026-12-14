@php $type = $field['type']; @endphp
<div class="iq-field iq-{{ $type }}">
    <label class="iq-label">{{ $field['label'] }}</label>
    @if ($type === 'textarea')
        <textarea class="form-control" name="{{ $name }}" rows="{{ substr_count((string) $value, "\n") > 3 ? 8 : 3 }}">{{ $value }}</textarea>
    @elseif ($type === 'toggle')
        <input type="hidden" name="{{ $name }}" value="0">
        <label class="iq-switch"><input type="checkbox" name="{{ $name }}" value="1" {{ $value === '1' ? 'checked' : '' }}><span></span></label>
    @elseif ($type === 'color')
        <div class="iq-color"><input type="color" value="{{ $value }}" oninput="this.nextElementSibling.value=this.value"><input type="text" class="form-control" name="{{ $name }}" value="{{ $value }}"></div>
    @elseif ($type === 'image')
        <div class="iq-image">
            <img src="{{ $value !== '' ? $iq->img($value) : '' }}" alt="" class="iq-preview" @if($value === '') style="display:none" @endif>
            <div class="iq-image-controls">
                <input type="hidden" name="{{ $name }}" value="{{ $value }}" class="js-iq-existing">
                <div class="media-picker-field" data-folder="">
                    <input type="hidden" name="library_up[{{ $key }}]" value="" class="js-media-library-path">
                    <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
                        <input type="file" name="up[{{ $key }}]" accept="image/*" class="form-control-file iq-file js-media-file">
                        <button type="button" class="btn btn-outline-primary btn-sm js-open-media-picker">
                            <i class="fas fa-images"></i> {{ __('Browse library') }}
                        </button>
                    </div>
                    <div class="js-media-preview mt-2" style="display:none">
                        <img src="" alt="" class="js-media-preview-img rounded border" style="max-height:100px;display:none">
                        <button type="button" class="btn btn-link btn-sm text-danger js-clear-media-pick p-0">{{ __('Clear library selection') }}</button>
                    </div>
                </div>
                @if ($value !== '')
                    <label class="iq-remove"><input type="checkbox" name="rm[{{ $key }}]" value="1"> ছবি মুছে ফেলুন</label>
                @endif
            </div>
        </div>
    @else
        <input type="text" class="form-control" name="{{ $name }}" value="{{ $value }}">
    @endif
</div>
