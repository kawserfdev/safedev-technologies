@extends('layouts.dashboard')
@section('title', 'Support Tickets')

@php
    $tkStatusBadge = function ($status) {
        return match (strtolower((string) $status)) {
            'pending' => 'warning',
            'replied', 'answered' => 'success',
            'open' => 'info',
            'closed' => '',
            default => 'primary',
        };
    };
@endphp

@push('styles')
<style>
    .tk-list .tk-item { display: flex; align-items: flex-start; gap: 16px; padding: 18px 22px; border-bottom: 1px solid #eef1f6; transition: background .18s; }
    .tk-list .tk-item:last-child { border-bottom: 0; }
    .tk-list .tk-item:hover { background: #fafbff; }
    .tk-list .tk-main { flex: 1; min-width: 0; }
    .tk-list .tk-title { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 10px; margin-bottom: 4px; }
    .tk-list .tk-title a { font-size: 15px; font-weight: 700; color: var(--db-text); }
    .tk-list .tk-title a:hover { color: var(--db-brand); }
    .tk-list .tk-meta { display: flex; flex-wrap: wrap; gap: 4px 16px; font-size: 12.5px; color: var(--db-muted); }
    .tk-list .tk-excerpt { margin: 8px 0 0; font-size: 13.5px; color: #4b5671; word-break: break-word; }
    .tk-list .tk-action { flex-shrink: 0; align-self: center; }
    @media (max-width: 575.98px) {
        .tk-list .tk-item { flex-wrap: wrap; padding: 16px; }
        .tk-list .tk-item > .db-item-icon { display: none; }
        .tk-list .tk-action { width: 100%; }
        .tk-list .tk-action .db-btn { width: 100%; }
    }
</style>
@endpush

@section('contents')
<div class="tk-page">
    <div class="db-page-head">
        <div>
            <h2>Support tickets</h2>
            <p>Track your requests and chat with our support team.</p>
        </div>
        <div class="db-page-actions">
            <button type="button" class="db-btn" data-bs-toggle="modal" data-bs-target="#newTicket">
                <i class="fa-solid fa-circle-plus"></i> New ticket
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="db-alert db-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            <button type="button" class="db-alert-close" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
        </div>
    @endif

    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-life-ring"></i> Your tickets</h3>
                <p>{{ $tickets->total() }} {{ $tickets->total() === 1 ? 'ticket' : 'tickets' }} in total</p>
            </div>
        </div>

        @if ($tickets->count())
            <div class="tk-list">
                @foreach($tickets as $ticket)
                    <div class="tk-item">
                        <div class="db-item-icon"><i class="fa-solid fa-ticket"></i></div>
                        <div class="tk-main">
                            <div class="tk-title">
                                <a href="{{ route('user.support.view', $ticket->id) }}">{{ $ticket->subject }}</a>
                                <span class="db-badge {{ $tkStatusBadge($ticket->status) }}">{{ ucfirst($ticket->status) }}</span>
                            </div>
                            <div class="tk-meta">
                                <span><i class="fa-solid fa-hashtag me-1"></i>Ticket #{{ $ticket->id }}</span>
                                <span><i class="fa-regular fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($ticket->created_at)->format('d M, Y h:i A') }}</span>
                            </div>
                            <p class="tk-excerpt">{{ Str::limit($ticket->message, 150) }}</p>
                        </div>
                        <div class="tk-action">
                            <a href="{{ route('user.support.view', $ticket->id) }}" class="db-btn outline sm">
                                View &amp; reply <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="db-empty">
                <div class="db-empty-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                <h4>No tickets yet</h4>
                <p>Need help with a service or an order? Open a ticket and our team will get back to you.</p>
                <button type="button" class="db-btn" data-bs-toggle="modal" data-bs-target="#newTicket">
                    <i class="fa-solid fa-circle-plus"></i> Open a ticket
                </button>
            </div>
        @endif

        @if ($tickets->hasPages())
            <div class="db-card-foot d-flex justify-content-center">
                {{ $tickets->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- New ticket modal --}}
    <div class="modal fade" id="newTicket" tabindex="-1" aria-labelledby="newTicketLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="newTicketLabel"><i class="fa-solid fa-headset me-2 text-primary"></i>Open a new ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('user.support.store') }}" method="POST" class="db-form">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="tk-subject">Subject</label>
                            <input type="text" id="tk-subject" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="A short summary of the issue" required>
                            @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label for="tk-message">Description</label>
                            <textarea id="tk-message" name="message" class="form-control" rows="5" placeholder="Describe your issue in detail..." required>{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <input type="hidden" name="priority" value="medium">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="db-btn light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="db-btn"><i class="fa-solid fa-paper-plane"></i> Submit ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@if ($errors->has('subject') || $errors->has('message'))
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('newTicket')).show();
        });
    </script>
    @endpush
@endif
