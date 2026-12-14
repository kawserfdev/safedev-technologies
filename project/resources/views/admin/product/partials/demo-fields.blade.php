@php
    $demoRows = old('demo_links', $demos ?? []);
    if (empty($demoRows)) {
        $demoRows = [['label' => 'লাইভ দেখুন', 'url' => '']];
    }
@endphp

<div class="row">
    <div class="col-lg-4 text-right">
        <h4 class="heading">{{ __('Live Demo Links') }}</h4>
        <small class="text-muted">একাধিক ডেমো থাকলে সব বাটন নিচে description-এ দেখাবে</small>
    </div>
    <div class="col-lg-7">
        <div id="demoRows">
            @foreach($demoRows as $index => $demo)
                <div class="demo-row border rounded p-3 mb-3 bg-light">
                    <div class="form-group mb-2">
                        <input type="text"
                               name="demo_links[{{ $index }}][label]"
                               class="input-field"
                               value="{{ $demo['label'] ?? 'লাইভ দেখুন' }}"
                               maxlength="100"
                               placeholder="বাটনের নাম (যেমন: ডেমো ১, Admin Demo)">
                    </div>
                    <div class="d-flex align-items-center" style="gap:10px;">
                        <input type="url"
                               name="demo_links[{{ $index }}][url]"
                               class="input-field mb-0"
                               value="{{ $demo['url'] ?? '' }}"
                               maxlength="2048"
                               placeholder="https://demo.example.com">
                        <button type="button" class="btn btn-outline-danger demo-remove" title="মুছুন">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" id="addDemoRow" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-plus-circle mr-1"></i> আরও ডেমো যোগ করুন
        </button>
        <small class="text-muted d-block mt-2">১টি ডেমো থাকলে উপরে buy বাটনের পাশে দেখাবে। ২+ ডেমো থাকলে সব নিচে description-এ দেখাবে।</small>
    </div>
</div>

<template id="demoRowTemplate">
    <div class="demo-row border rounded p-3 mb-3 bg-light">
        <div class="form-group mb-2">
            <input type="text" data-name="label" class="input-field" maxlength="100" placeholder="বাটনের নাম (যেমন: ডেমো ১)">
        </div>
        <div class="d-flex align-items-center" style="gap:10px;">
            <input type="url" data-name="url" class="input-field mb-0" maxlength="2048" placeholder="https://demo.example.com">
            <button type="button" class="btn btn-outline-danger demo-remove" title="মুছুন">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var container = document.getElementById('demoRows');
    var addButton = document.getElementById('addDemoRow');
    var template = document.getElementById('demoRowTemplate');
    if (!container || !addButton || !template) return;

    var nextIndex = container.querySelectorAll('.demo-row').length;

    addButton.addEventListener('click', function () {
   // demo-fields.blade.php
if (container.querySelectorAll('.demo-row').length >= 100) {
            alert('সর্বোচ্চ ২০টি ডেমো লিংক যোগ করা যাবে।');
            return;
        }

        var row = template.content.firstElementChild.cloneNode(true);
        row.querySelector('[data-name="label"]').name = 'demo_links[' + nextIndex + '][label]';
        row.querySelector('[data-name="label"]').value = 'লাইভ দেখুন';
        row.querySelector('[data-name="url"]').name = 'demo_links[' + nextIndex + '][url]';
        nextIndex++;
        container.appendChild(row);
    });

    container.addEventListener('click', function (event) {
        var removeButton = event.target.closest('.demo-remove');
        if (!removeButton) return;

        var rows = container.querySelectorAll('.demo-row');
        var row = removeButton.closest('.demo-row');
        if (rows.length === 1) {
            row.querySelectorAll('input').forEach(function (input) {
                if (input.dataset.name === 'label') {
                    input.value = 'লাইভ দেখুন';
                } else {
                    input.value = '';
                }
            });
            return;
        }
        row.remove();
    });
});
</script>
