@php $p = $data ?? null; @endphp

<div class="row">
    <div class="col-lg-4"></div>
    <div class="col-lg-7">
        <h5 class="font-weight-bold text-primary mb-2"><i class="fas fa-calendar-alt"></i> {{ __('Subscription (Years only)') }}</h5>
        <hr>
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-4 text-right"><h4 class="heading">{{ __('Subscription') }}</h4></div>
    <div class="col-lg-7">
        <div class="border rounded p-3 bg-light">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="subscription_enabled" value="1" id="subscription_enabled" {{ old('subscription_enabled', $p->subscription_enabled ?? false) ? 'checked' : '' }}>
                <label class="form-check-label font-weight-bold" for="subscription_enabled">
                    {{ __('Enable subscription') }}
                </label>
                <small class="text-muted d-block mt-1">
                    টিক দিলে কাস্টমার শুধু <strong>বছরভিত্তিক</strong> প্ল্যান কিনতে পারবে (১ / ২ / ৩ / ৫ বছর)। যে বছরের দাম দিবেন শুধু সেটা দেখাবে।
                </small>
            </div>

            {{-- Keep short-cycle columns empty so old monthly/6-month offers are cleared when saving --}}
            <input type="hidden" name="price_monthly" value="">
            <input type="hidden" name="price_semiannual" value="">

            <div id="subscriptionFields" style="{{ old('subscription_enabled', $p->subscription_enabled ?? false) ? '' : 'display:none' }}">
                <label class="small font-weight-bold d-block mb-2 text-dark">কত বছরের সাবস্ক্রিপশন — দাম (৳)</label>
                <div class="row">
                    @foreach (['yearly' => '১ বছর', '2year' => '২ বছর', '3year' => '৩ বছর', '5year' => '৫ বছর'] as $key => $bnLabel)
                        @php $cycle = \App\Models\License::CYCLES[$key]; @endphp
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold mb-1" for="price_{{ $key }}">{{ $bnLabel }} ({{ $cycle['label'] }})</label>
                            <input type="number" step="0.01" min="0" name="price_{{ $key }}" id="price_{{ $key }}" class="input-field" value="{{ old('price_' . $key, $p->{'price_' . $key} ?? '') }}" placeholder="খালি = অফার নাই">
                        </div>
                    @endforeach
                </div>

                <div class="row mt-2">
                    <div class="col-md-4 mb-2">
                        <label class="small font-weight-bold mb-1" for="setup_fee">{{ __('Setup fee') }} (৳)</label>
                        <input type="number" step="0.01" min="0" name="setup_fee" id="setup_fee" class="input-field" value="{{ old('setup_fee', $p->setup_fee ?? 2200) }}">
                    </div>
                    <div class="col-md-8 mb-2 d-flex align-items-end">
                        <small class="text-muted">প্রথম পেমেন্টের সাথে যোগ। ০ দিলে নেবে না।</small>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12"><label class="small font-weight-bold mb-1">{{ __('Our nameservers') }}</label></div>
                    @foreach (['subscription_ns1' => 'ns1.example.com', 'subscription_ns2' => 'ns2.example.com'] as $field => $placeholder)
                        <div class="col-md-6 mb-2">
                            <input type="text" name="{{ $field }}" class="input-field" value="{{ old($field, $p->{$field} ?? '') }}" placeholder="{{ $placeholder }}" maxlength="255">
                        </div>
                    @endforeach
                    <div class="col-12"><small class="text-muted">খালি রাখলে <a href="{{ route('admin.nameservers.edit') }}">Nameservers</a> সেটিং থেকে যাবে।</small></div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cb = document.getElementById('subscription_enabled');
    var box = document.getElementById('subscriptionFields');
    if (cb && box) {
        cb.addEventListener('change', function () {
            box.style.display = cb.checked ? '' : 'none';
        });
    }
});
</script>
