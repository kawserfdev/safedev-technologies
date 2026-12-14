@extends('layouts.admin')

@section('styles')
<style>
    .iq-wrap { padding: 20px; }
    .iq-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 18px; }
    .iq-tabs a { padding: 8px 14px; border-radius: 6px; background: #eef1f6; color: #333; font-weight: 600; text-decoration: none; }
    .iq-tabs a.active { background: #fec418; color: #1e1e1e; }
    .iq-card { background: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,.05); }
    .iq-help { background: #fef9e7; border-left: 4px solid #fec418; padding: 10px 14px; margin-bottom: 18px; font-size: 14px; }
    .iq-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px 20px; }
    .iq-field { margin-bottom: 4px; }
    .iq-label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
    .iq-field textarea { font-family: inherit; }
    .iq-color { display: flex; gap: 8px; }
    .iq-color input[type=color] { width: 48px; height: 38px; padding: 0; border: 1px solid #ccc; border-radius: 4px; }
    .iq-image { display: flex; gap: 12px; align-items: flex-start; }
    .iq-preview { width: 90px; height: 70px; object-fit: contain; background: #e9edf3; border-radius: 6px; padding: 4px; }
    .iq-remove { display: block; font-size: 13px; color: #c0392b; margin-top: 6px; font-weight: normal; }
    .iq-switch { position: relative; display: inline-block; width: 46px; height: 24px; }
    .iq-switch input { opacity: 0; width: 0; height: 0; }
    .iq-switch span { position: absolute; inset: 0; background: #ccc; border-radius: 24px; cursor: pointer; transition: .2s; }
    .iq-switch span:before { content: ""; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
    .iq-switch input:checked + span { background: #fec418; }
    .iq-switch input:checked + span:before { transform: translateX(22px); }
    .iq-repeater { grid-column: 1 / -1; border: 1px solid #e3e7ee; border-radius: 8px; padding: 14px; background: #fafbfd; }
    .iq-repeater > h5 { font-weight: 700; margin-bottom: 6px; }
    .iq-hint { font-size: 13px; color: #666; margin-bottom: 10px; }
    .iq-row { background: #fff; border: 1px solid #e3e7ee; border-radius: 8px; padding: 14px; margin-bottom: 10px; }
    .iq-row-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .iq-row-head strong { color: #946600; }
    .iq-row-head button { margin-left: 4px; }
    .iq-actions { display: flex; gap: 10px; margin-top: 20px; align-items: center; }
</style>
@endsection

@section('content')
<div class="iq-wrap">
    <h3 class="mb-3">হোমপেজ ডিজাইন — সব লেখা, ছবি, মেনু ও রং</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="iq-tabs">
        @foreach ($schema as $key => $sec)
            <a href="{{ route('admin.inqord-home.edit', $key) }}" class="{{ $key === $section ? 'active' : '' }}">{{ $sec['title'] }}</a>
        @endforeach
        <a href="{{ route('admin.route-guide.index') }}" style="background:#1e1e1e;color:#fec418">রাউট ও পেজ গাইড</a>
        <a href="{{ url('/') }}" target="_blank" style="background:#198754;color:#fff">সাইট দেখুন ↗</a>
    </div>

    <div class="iq-card">
        <div class="iq-help">
            <b>টিপস:</b> টাইটেলে কোনো শব্দ <code>[এভাবে]</code> ব্র্যাকেটে লিখলে সেটা প্রধান রঙে হাইলাইট হবে। নতুন লাইনে লিখলে সাইটেও নতুন লাইন হবে।
            লিংক তালিকায় প্রতি লাইনে <code>লেখা | লিংক</code> লিখুন (যেমন <code>About us | /about</code>)।
        </div>

        <form action="{{ route('admin.inqord-home.update', $section) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="iq-grid">
                @foreach ($schema[$section]['fields'] as $name => $field)
                    @if ($field['type'] === 'repeater')
                        <div class="iq-repeater" data-repeater="{{ $name }}">
                            <h5>{{ $field['label'] }}</h5>
                            @if (!empty($field['hint']))<div class="iq-hint">{{ $field['hint'] }}</div>@endif
                            <div class="iq-rows">
                                @foreach ((array) ($data[$name] ?? []) as $i => $row)
                                    @php $rk = 'r' . $i; @endphp
                                    <div class="iq-row">
                                        <div class="iq-row-head">
                                            <strong>#<span class="iq-num">{{ $loop->iteration }}</span></strong>
                                            <span>
                                                <button type="button" class="btn btn-sm btn-light iq-up">▲</button>
                                                <button type="button" class="btn btn-sm btn-light iq-down">▼</button>
                                                <button type="button" class="btn btn-sm btn-danger iq-del">মুছুন</button>
                                            </span>
                                        </div>
                                        <div class="iq-grid">
                                            @foreach ($field['fields'] as $sub => $subField)
                                                @include('admin.inqord-home.field', [
                                                    'field' => $subField,
                                                    'name' => "f[$name][$rk][$sub]",
                                                    'key' => "$name.$rk.$sub",
                                                    'value' => (string) ($row[$sub] ?? ''),
                                                ])
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <template>
                                <div class="iq-row">
                                    <div class="iq-row-head">
                                        <strong>#<span class="iq-num"></span></strong>
                                        <span>
                                            <button type="button" class="btn btn-sm btn-light iq-up">▲</button>
                                            <button type="button" class="btn btn-sm btn-light iq-down">▼</button>
                                            <button type="button" class="btn btn-sm btn-danger iq-del">মুছুন</button>
                                        </span>
                                    </div>
                                    <div class="iq-grid">
                                        @foreach ($field['fields'] as $sub => $subField)
                                            @include('admin.inqord-home.field', [
                                                'field' => $subField,
                                                'name' => "f[$name][__KEY__][$sub]",
                                                'key' => "$name.__KEY__.$sub",
                                                'value' => $subField['type'] === 'toggle' ? '1' : '',
                                            ])
                                        @endforeach
                                    </div>
                                </div>
                            </template>
                            <button type="button" class="btn btn-sm btn-primary iq-add">+ নতুন যোগ করুন</button>
                        </div>
                    @else
                        @include('admin.inqord-home.field', [
                            'field' => $field,
                            'name' => "f[$name]",
                            'key' => $name,
                            'value' => (string) ($data[$name] ?? ''),
                        ])
                    @endif
                @endforeach
            </div>

            <div class="iq-actions">
                <button type="submit" class="btn btn-primary btn-lg">সেভ করুন</button>
            </div>
        </form>

        <form action="{{ route('admin.inqord-home.reset', $section) }}" method="POST" class="mt-3"
              onsubmit="return confirm('এই সেকশনের সব লেখা ও ছবি ডেমোর মতো ডিফল্টে ফেরত যাবে। নিশ্চিত?')">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">এই সেকশন ডিফল্টে ফেরত নিন</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var counter = 0;

    function renumber(box) {
        box.querySelectorAll(':scope > .iq-rows > .iq-row').forEach(function (row, i) {
            row.querySelector('.iq-num').textContent = i + 1;
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.iq-add, .iq-del, .iq-up, .iq-down');
        if (!btn) return;
        var box = btn.closest('.iq-repeater');
        var rows = box.querySelector('.iq-rows');
        var row = btn.closest('.iq-row');

        if (btn.classList.contains('iq-add')) {
            var html = box.querySelector('template').innerHTML.replace(/__KEY__/g, 'n' + Date.now() + (counter++));
            rows.insertAdjacentHTML('beforeend', html);
        } else if (btn.classList.contains('iq-del')) {
            if (confirm('এটা মুছে ফেলবেন?')) row.remove();
        } else if (btn.classList.contains('iq-up') && row.previousElementSibling) {
            rows.insertBefore(row, row.previousElementSibling);
        } else if (btn.classList.contains('iq-down') && row.nextElementSibling) {
            rows.insertBefore(row.nextElementSibling, row);
        }
        renumber(box);
    });

    document.addEventListener('change', function (e) {
        if (!e.target.classList.contains('iq-file') || !e.target.files[0]) return;
        var img = e.target.closest('.iq-image').querySelector('.iq-preview');
        img.src = URL.createObjectURL(e.target.files[0]);
        img.style.display = '';
    });
})();
</script>
@endsection
