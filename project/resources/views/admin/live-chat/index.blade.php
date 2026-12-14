@extends('layouts.admin')

@section('styles')
<style>
.lc-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px}
.lc-stat{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;box-shadow:0 1px 3px rgba(15,23,42,.06);display:flex;gap:12px;align-items:center}
.lc-stat__icon{width:42px;height:42px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center}
.lc-stat__icon--open{background:#ecfdf5;color:#047857}
.lc-stat__icon--unread{background:#fef2f2;color:#b91c1c}
.lc-stat__icon--all{background:#eff6ff;color:#1d4ed8}
.lc-stat strong{display:block;font-size:1.15rem;color:#0f172a}
.lc-stat span{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#64748b}
.lc-row-unread{background:#fff7ed!important}
.lc-preview{color:#64748b;font-size:.82rem;max-width:360px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
@media(max-width:768px){.lc-stats{grid-template-columns:1fr}}
</style>
@endsection

@section('content')
<div class="content-area adm-pro">
    @include('admin.partials.pro-hero', [
        'icon' => 'fas fa-comments',
        'title' => __('Live Chat'),
        'subtitle' => __('ওয়েবসাইট ভিজিটরদের সাথে সরাসরি কথা বলুন'),
        'breadcrumbs' => [
            ['label' => __('Dashboard'), 'url' => route('admin.dashboard')],
            ['label' => __('Live Chat'), 'url' => null],
        ],
    ])

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="lc-stats">
        <div class="lc-stat">
            <div class="lc-stat__icon lc-stat__icon--open"><i class="fas fa-door-open"></i></div>
            <div><span>Open</span><strong>{{ $openCount }}</strong></div>
        </div>
        <div class="lc-stat">
            <div class="lc-stat__icon lc-stat__icon--unread"><i class="fas fa-envelope"></i></div>
            <div><span>Unread</span><strong>{{ $unreadCount }}</strong></div>
        </div>
        <div class="lc-stat">
            <div class="lc-stat__icon lc-stat__icon--all"><i class="fas fa-comments"></i></div>
            <div><span>Total</span><strong>{{ $conversations->total() }}</strong></div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title"><i class="fas fa-inbox"></i> {{ __('Conversations') }}</h3>
        </div>
        <div class="adm-panel__body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ভিজিটর</th>
                            <th>শেষ মেসেজ</th>
                            <th>স্ট্যাটাস</th>
                            <th>সময়</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($conversations as $c)
                        <tr class="{{ $c->admin_unread > 0 ? 'lc-row-unread' : '' }}">
                            <td>{{ $c->id }}</td>
                            <td>
                                <strong>{{ $c->displayName() }}</strong>
                                @if($c->admin_unread > 0)
                                    <span class="badge badge-danger">{{ $c->admin_unread }}</span>
                                @endif
                                <div class="small text-muted">
                                    {{ $c->visitor_email ?: '—' }}
                                    @if($c->visitor_phone) · {{ $c->visitor_phone }} @endif
                                </div>
                            </td>
                            <td>
                                <div class="lc-preview">{{ optional($c->latestMessage)->message ?: '—' }}</div>
                            </td>
                            <td>
                                @if($c->status === 'open')
                                    <span class="badge badge-success">Open</span>
                                @else
                                    <span class="badge badge-secondary">Closed</span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                {{ optional($c->last_message_at)->diffForHumans() ?: optional($c->created_at)->diffForHumans() }}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.live-chat.show', $c->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-comment"></i> চ্যাট
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">এখনো কোনো লাইভ চ্যাট নেই।</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($conversations->hasPages())
            <div class="p-3">{{ $conversations->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
