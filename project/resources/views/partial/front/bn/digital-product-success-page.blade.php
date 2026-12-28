@push('styles')
<style>
.dps-page .dps-card { background: var(--base-white); border-radius: 20px; padding: 40px; box-shadow: 0 3px 15px 0 rgba(43, 52, 59, .10); border-top: 5px solid var(--base-skin); }
.dps-page .dps-alert { display: flex; gap: 12px; align-items: flex-start; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 15px; }
.dps-page .dps-alert i { margin-top: 3px; }
.dps-page .dps-alert.success { background: #e7f7ee; color: #146c3b; }
.dps-page .dps-alert.warning { background: #fff4e0; color: #8a5300; }
.dps-page .dps-head { margin-bottom: 26px; }
.dps-page .dps-product { display: flex; gap: 20px; align-items: center; background: var(--base-grey); border-radius: 15px; padding: 18px; margin-bottom: 24px; }
.dps-page .dps-product img { width: 96px; height: 96px; object-fit: cover; object-position: top; border-radius: 12px; flex-shrink: 0; background: var(--base-white); }
.dps-page .dps-badge { display: inline-flex; align-items: center; gap: 6px; background: #e7f7ee; color: #146c3b; border-radius: 30px; padding: 4px 12px; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
.dps-page .dps-product h4 { color: var(--base-dark); font-size: 20px; line-height: 1.35; font-weight: 500; margin: 0 0 4px; }
.dps-page .dps-amount { color: var(--base-skin); font-weight: 700; font-size: 20px; font-family: var(--base-headingfont); }
.dps-page .dps-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 24px; }
.dps-page .dps-item { background: var(--base-white); border: 1px solid #e6ebf3; border-radius: 12px; padding: 14px 16px; }
.dps-page .dps-item .label { font-size: 12px; color: #5b6880; margin-bottom: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
.dps-page .dps-item .value { font-size: 15px; color: var(--base-dark); font-weight: 600; word-break: break-word; }
.dps-page .dps-license { background: #e7f7ee; border: 1px solid #b6e6cb; border-radius: 15px; padding: 20px 22px; margin-bottom: 24px; }
.dps-page .dps-license .dps-license-title { font-weight: 600; color: #146c3b; }
.dps-page .dps-license .dps-license-title i { margin-right: 8px; }
.dps-page .dps-license .dps-license-domain { font-size: 14px; color: #5b6880; margin-top: 4px; }
.dps-page .dps-license-key { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: var(--base-white); border: 1px dashed #1a8a4c; border-radius: 12px; padding: 10px 10px 10px 16px; margin-top: 12px; }
.dps-page .dps-license-key code { color: #146c3b; font-size: 15px; font-weight: 700; word-break: break-all; background: none; }
.dps-page .dps-license-key .prt-btn { padding: 9px 20px 10px; font-size: 14px; border-radius: 30px; flex-shrink: 0; }
.dps-page .dps-options-title { font-size: 13px; font-weight: 700; color: var(--base-skin); text-transform: uppercase; letter-spacing: .08em; margin: 6px 0 16px; text-align: center; }
.dps-page .dps-option { background: var(--base-grey); border-radius: 15px; padding: 22px; margin-bottom: 16px; }
.dps-page .dps-option-head { display: flex; gap: 14px; align-items: center; margin-bottom: 14px; }
.dps-page .dps-option-icon { width: 48px; height: 48px; flex: 0 0 48px; border-radius: 12px; background: var(--base-skin); color: var(--base-white); font-size: 20px; display: flex; align-items: center; justify-content: center; }
.dps-page .dps-option-head h4 { font-size: 18px; line-height: 1.35; font-weight: 500; color: var(--base-dark); margin: 0; }
.dps-page .dps-option-head span { display: block; font-size: 14px; color: #5b6880; }
.dps-page .dps-option .sub { font-size: 14px; color: #5b6880; margin-bottom: 14px; line-height: 1.65; }
.dps-page .dps-drive { background: var(--base-white); border: 1px solid #e6ebf3; border-radius: 12px; padding: 16px 18px; margin-top: 16px; }
.dps-page .dps-drive .title { font-weight: 600; color: var(--base-dark); margin-bottom: 6px; }
.dps-page .dps-drive .title i { color: var(--base-skin); }
.dps-page .dps-card .prt-btn { border-radius: 30px; }
.dps-page .dps-card .prt-btn i { margin-right: 8px; }
.dps-page .dps-actions { text-align: center; margin-top: 8px; }
.dps-page .dps-foot { margin-top: 26px; padding-top: 20px; border-top: 1px solid #e6ebf3; }
.dps-page .dps-foot .about-featured-icon-box-inner { justify-content: center; align-items: center; }
.dps-page .dps-foot i { color: var(--base-skin); font-size: 20px; }
.dps-page .dps-foot p { margin: 0; color: #5b6880; font-size: 14px; }
@media (max-width: 767px) {
    .dps-page .dps-card { padding: 28px 18px; }
    .dps-page .dps-grid { grid-template-columns: 1fr; }
    .dps-page .dps-product { flex-direction: column; text-align: center; }
    .dps-page .dps-license-key { flex-direction: column; align-items: stretch; text-align: center; padding: 12px; }
}
</style>
@endpush

<div class="dps-page">
    <section class="prt-row bg-base-grey clearfix">
        <div class="container">
            <div class="row justify-content-center wow fadeInUp">
                <div class="col-lg-9 col-xl-8">
                    <div class="dps-card">
                        @if(session('success'))
                            <div class="dps-alert success"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>
                        @endif

                        <div class="dps-head section-title-block">
                            <div class="subtitle-wrapper"><div class="subtitle"><h2>Order complete</h2></div></div>
                            <div class="section-title"><h3 class="title">Your purchase is <span>confirmed</span></h3></div>
                        </div>

                        <div class="dps-product">
                            @if($order->product?->photo)
                                <img src="{{ asset_image('assets/images/products/'.$order->product->photo) }}" alt="{{ $order->product->name }}">
                            @endif
                            <div>
                                <span class="dps-badge"><i class="fas fa-check-circle"></i> Purchased item</span>
                                <h4>{{ $order->product->name }}</h4>
                                <div class="dps-amount">৳ {{ number_format($order->amount, 0) }}</div>
                            </div>
                        </div>

                        <div class="dps-grid">
                            <div class="dps-item">
                                <div class="label">Order no.</div>
                                <div class="value">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                            <div class="dps-item">
                                <div class="label">Invoice ID</div>
                                <div class="value">{{ $order->invoice_id ?: '—' }}</div>
                            </div>
                            <div class="dps-item">
                                <div class="label">Name</div>
                                <div class="value">{{ $order->customer_name }}</div>
                            </div>
                            <div class="dps-item">
                                <div class="label">Email</div>
                                <div class="value">{{ $order->customer_email }}</div>
                            </div>
                            <div class="dps-item">
                                <div class="label">Payment date</div>
                                <div class="value">{{ $order->paid_at?->format('d M Y, h:i A') ?: now()->format('d M Y, h:i A') }}</div>
                            </div>
                            <div class="dps-item">
                                <div class="label">File</div>
                                <div class="value">{{ $order->product->digital_file_name ?: 'Digital download' }}</div>
                            </div>
                            @if($order->product?->requiresInstallDomain())
                            <div class="dps-item">
                                <div class="label">Install domain</div>
                                <div class="value">{{ $order->install_domain ?: '—' }}</div>
                            </div>
                            @endif
                        </div>

                        @if($order->license)
                            <div class="dps-license">
                                <div class="dps-license-title"><i class="fas fa-key"></i>Your license has been generated automatically</div>
                                <div class="dps-license-domain">Domain: {{ $order->license->domain_name }}</div>
                                <div class="dps-license-key">
                                    <code id="productLicenseKey">{{ $order->license->license_key }}</code>
                                    <button type="button" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor" onclick="navigator.clipboard.writeText(document.getElementById('productLicenseKey').textContent);this.textContent='Copied'">Copy</button>
                                </div>
                            </div>
                        @elseif($order->isPaid() && $order->product?->requiresInstallDomain())
                            <div class="dps-alert warning"><i class="fas fa-exclamation-triangle"></i><div>We couldn't generate your license. Please contact support and include your order number.</div></div>
                        @endif

                        @php
                            $hasDownload = $order->product?->hasDirectDownload() && $order->canDownload();
                            $hasDrive = $order->product?->hasDriveFolderAccess();
                            $driveReady = $order->hasDriveAccess();
                        @endphp

                        @if($order->isPaid() && ($hasDownload || $hasDrive))
                            @if($hasDownload && $hasDrive)
                                <div class="dps-options-title">You have two delivery options</div>
                            @endif

                            @if($hasDownload)
                                <div class="dps-option">
                                    <div class="dps-option-head">
                                        <div class="dps-option-icon"><i class="flaticon-dowload"></i></div>
                                        <div>
                                            <h4>Option 1: Direct download</h4>
                                            <span>{{ $order->downloadsRemaining() }} / {{ $order->download_limit }} downloads remaining</span>
                                        </div>
                                    </div>
                                    @if($order->canDownload())
                                        <a href="{{ route('digital-product.download', $order->download_token) }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                            <i class="fas fa-download"></i> Download now
                                        </a>
                                    @else
                                        <div class="dps-alert warning mb-0"><i class="fas fa-exclamation-triangle"></i><div>Download limit reached — please contact support.</div></div>
                                    @endif
                                    @if($order->driveFileUrl())
                                        <div class="dps-drive">
                                            <div class="title"><i class="fab fa-google-drive me-2"></i>Gmail → Google Drive file</div>
                                            @if($driveReady)
                                                <div class="sub">
                                                    The file has been shared with <strong>{{ $order->drive_access_email ?: $order->customer_email }}</strong>.
                                                    Check your Gmail inbox or <em>Shared with me</em> in Google Drive.
                                                </div>
                                                <a href="{{ $order->driveFileUrl() }}" target="_blank" rel="noopener" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">
                                                    <i class="fab fa-google-drive"></i> Open Drive file
                                                </a>
                                            @else
                                                <div class="sub mb-0">Gmail sharing is being processed — please refresh this page.</div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($hasDrive)
                                <div class="dps-option">
                                    <div class="dps-option-head">
                                        <div class="dps-option-icon"><i class="fab fa-google-drive"></i></div>
                                        <div><h4>Option 2: Google Drive folder access</h4></div>
                                    </div>
                                    @if($driveReady)
                                        <div class="sub">
                                            Drive folder access has been granted only to <strong>{{ $order->drive_access_email }}</strong>.
                                            No other email has been given access — check your Gmail/Drive notifications.
                                        </div>
                                        @if($order->driveFolderUrl())
                                            <a href="{{ $order->driveFolderUrl() }}" target="_blank" rel="noopener" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-skincolor">
                                                <i class="fab fa-google-drive"></i> Open Drive folder
                                            </a>
                                        @endif
                                    @else
                                        <div class="sub mb-0">Drive access is being processed — please refresh in a little while or contact support.</div>
                                    @endif
                                </div>
                            @endif

                            <div class="dps-actions">
                                <a href="{{ route('user.digital-downloads.index') }}" class="prt-btn prt-btn-size-md prt-btn-shape-rounded prt-btn-style-fill prt-btn-color-darkcolor">My downloads</a>
                            </div>
                        @elseif($order->isPaid())
                            <div class="dps-alert warning"><i class="fas fa-exclamation-triangle"></i><div>Delivery options are currently unavailable — please contact support.</div></div>
                        @else
                            <div class="dps-alert warning"><i class="fas fa-clock"></i><div>Your payment is being confirmed — please refresh in a little while.</div></div>
                        @endif

                        <div class="dps-foot about-featured-icon-box">
                            <div class="about-featured-icon-box-inner d-flex">
                                <div class="prt-icon-box pr-10"><i class="flaticon-check-box"></i></div>
                                <p>Bookmark this page — you can download again until your limit is reached.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
