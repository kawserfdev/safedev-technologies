<div class="iq-card no-hover h-auto iq-legal-contact">
    <h3>Need help?</h3>
    <p class="mb-4">{{ $contactText ?? 'If you have any questions, please get in touch with us.' }}</p>
    <div class="row g-4">
        @if (!empty($gs->email))
            <div class="col-md-4">
                <div class="iq-info">
                    <div class="iq-info-icon"><i class="ti-email"></i></div>
                    <div>
                        <h4>Email</h4>
                        <a href="mailto:{{ $gs->email }}">{{ $gs->email }}</a>
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($gs->phone))
            <div class="col-md-4">
                <div class="iq-info">
                    <div class="iq-info-icon"><i class="ti-mobile"></i></div>
                    <div>
                        <h4>Phone</h4>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $gs->phone) }}">{{ $gs->phone }}</a>
                    </div>
                </div>
            </div>
        @endif
        @if (!empty($gs->address))
            <div class="col-md-4">
                <div class="iq-info">
                    <div class="iq-info-icon"><i class="ti-location-pin"></i></div>
                    <div>
                        <h4>Address</h4>
                        <p>{{ $gs->address }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
