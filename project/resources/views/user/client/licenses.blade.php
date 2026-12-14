@extends('layouts.dashboard')
@section('title', 'My Licenses')

@push('styles')
<style>
    .lic-page .lic-filter { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .lic-page .lic-search { position: relative; flex: 1; min-width: 220px; }
    .lic-page .lic-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--db-muted); font-size: 14px; pointer-events: none; }
    .lic-page .lic-search .db-input { padding-left: 40px; min-height: 42px; }
    .lic-page .lic-filter .form-select { width: auto; min-width: 160px; min-height: 42px; }
    .lic-page .lic-key { display: inline-flex; align-items: center; gap: 6px; padding: 4px 4px 4px 12px; border: 1px dashed #c9d8f5; border-radius: 8px; background: var(--db-brand-50); }
    .lic-page .lic-key-text { font-family: ui-monospace, Consolas, monospace; font-weight: 600; font-size: 13px; color: var(--db-brand); word-break: break-all; }
    .lic-page .lic-copy { width: 28px; height: 28px; border: 0; border-radius: 6px; background: #fff; color: var(--db-muted); cursor: pointer; display: inline-grid; place-items: center; font-size: 13px; }
    .lic-page .lic-copy:hover { color: var(--db-brand); }
    .lic-page .domain-cell { display: flex; align-items: center; gap: 8px; }
    .lic-page .domain-cell a { color: var(--db-muted); font-size: 12px; }
    .lic-page .domain-cell a:hover { color: var(--db-brand); }
    .lic-page button.db-badge { border: 0; cursor: pointer; }
    .lic-page button.db-badge:disabled { opacity: .6; cursor: wait; }
    .lic-page .db-badge.lifetime { background: #f3e8ff; color: #7e22ce; }
    .lic-page .lic-actions { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
    .lic-page .db-btn.icon.sm { width: 34px; }
    .lic-delete-target { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 10px; background: var(--db-danger-50); color: #9b1c1c; font-size: 14px; word-break: break-all; }

    .lic-toast { position: fixed; bottom: 28px; right: 28px; z-index: 2000; display: none; align-items: center; gap: 10px; max-width: 340px; padding: 14px 20px; border-radius: 12px; background: var(--db-navy); color: #fff; font-size: 14px; font-weight: 500; box-shadow: var(--db-shadow-lg); }
    .lic-toast.show { display: flex; animation: licToastIn .3s ease; }
    .lic-toast.success .toast-icon { color: #4ade80; }
    .lic-toast.error .toast-icon { color: #f87171; }
    @keyframes licToastIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 767.98px) {
        .lic-page .lic-table thead { display: none; }
        .lic-page .lic-table tbody tr { display: block; padding: 14px 16px; border-bottom: 1px solid var(--db-line); }
        .lic-page .lic-table tbody td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 6px 0; border: 0; text-align: right; }
        .lic-page .lic-table tbody td::before { content: attr(data-label); flex-shrink: 0; color: var(--db-muted); font-size: 12px; font-weight: 600; text-transform: uppercase; text-align: left; }
        .lic-page .lic-table tbody td.lic-empty-cell { display: block; text-align: center; }
        .lic-page .lic-table tbody td.lic-empty-cell::before { display: none; }
        .lic-page .lic-table tbody tr:hover td { background: transparent; }
        .lic-toast { left: 16px; right: 16px; bottom: 90px; max-width: none; }
    }
</style>
@endpush

@section('contents')
<div class="lic-page">

    <div class="db-page-head">
        <div>
            <h2>My Licenses</h2>
            <p><strong>{{ $licenses->total() }}</strong> license(s) found</p>
        </div>
        <div class="db-page-actions">
            <a href="{{ route('user.license.generate.show') }}" class="db-btn">
                <i class="fa-solid fa-plus"></i> Generate New License
            </a>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div>
                <h3><i class="fa-solid fa-key"></i> License Keys</h3>
                <p>Copy keys, update the licensed domain, toggle status or renew expired licenses.</p>
            </div>
        </div>

        <div class="db-card-body" style="border-bottom:1px solid var(--db-line);">
            <form method="GET" action="{{ route('user.licenses') }}" id="searchForm" class="db-form lic-filter">
                <div class="lic-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" class="db-input"
                           placeholder="Search by license key or domain..."
                           value="{{ request('search') }}">
                </div>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ request('status','all') == 'all' ? 'selected' : '' }}>All statuses</option>
                    <option value="1"   {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0"   {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="db-btn">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
                @if(request('search') || (request('status') && request('status') !== 'all'))
                    <a href="{{ route('user.licenses') }}" class="db-btn light">
                        <i class="fa-solid fa-xmark"></i> Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="db-table-wrap">
            <table class="db-table lic-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>License Key</th>
                        <th>Domain</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($licenses as $i => $license)
                    <tr id="row-{{ $license->id }}">
                        <td data-label="#" class="db-muted">
                            {{ ($licenses->currentPage() - 1) * $licenses->perPage() + $i + 1 }}
                        </td>

                        <td data-label="License Key">
                            <div class="lic-key">
                                <span class="lic-key-text" id="key-{{ $license->id }}">{{ $license->license_key }}</span>
                                <button type="button" class="lic-copy" onclick="copyKey('{{ $license->license_key }}','{{ $license->id }}')" title="Copy key">
                                    <i class="fa-regular fa-copy" id="copy-icon-{{ $license->id }}"></i>
                                </button>
                            </div>
                        </td>

                        <td data-label="Domain">
                            <div class="domain-cell" id="domain-display-{{ $license->id }}">
                                <span class="db-cell-title">{{ $license->domain_name ?? 'N/A' }}</span>
                                <a href="http://{{ $license->domain_name }}" target="_blank" title="Visit site">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>
                        </td>

                        <td data-label="Expires">
                            @if($license->isSubscription())
                                @php $subState = $license->subscriptionState(); @endphp
                                <div>
                                    <span class="db-badge {{ ['active' => 'success', 'due_soon' => 'warning', 'payment_due' => 'danger'][$subState] }} no-dot">
                                        <i class="fa-solid fa-arrows-rotate"></i> {{ $license->cycleLabel() }}
                                    </span>
                                    <span class="db-cell-sub {{ $subState === 'payment_due' ? 'text-danger' : '' }}">
                                        @if($subState === 'payment_due')
                                            Payment due since {{ optional($license->expiry_date)->format('d M, Y') }}
                                        @else
                                            Renews {{ $license->expiry_date->format('d M, Y') }}
                                        @endif
                                    </span>
                                </div>
                            @elseif($license->expiry_date === null)
                                <div>
                                    <span class="db-badge lifetime no-dot"><i class="fa-solid fa-infinity"></i> Lifetime</span>
                                    <span class="db-cell-sub">Never expires</span>
                                </div>
                            @else
                                @php $expiry = \Carbon\Carbon::parse($license->expiry_date); @endphp
                                <div>
                                    <span class="db-cell-title">{{ $expiry->format('d M, Y') }}</span>
                                    <span class="db-cell-sub {{ $expiry->isPast() ? 'text-danger' : '' }}">
                                        {{ $expiry->isPast() ? 'Expired ' : 'Expires ' }}{{ $expiry->diffForHumans() }}
                                    </span>
                                </div>
                            @endif
                        </td>

                        <td data-label="Status">
                            <button type="button" class="db-badge {{ $license->status == 1 ? 'success' : 'danger' }} no-dot"
                                    id="status-btn-{{ $license->id }}"
                                    onclick="toggleStatus({{ $license->id }})"
                                    title="Click to change status">
                                <i class="fa-solid {{ $license->status == 1 ? 'fa-circle-check' : 'fa-circle-xmark' }}"
                                   id="status-icon-{{ $license->id }}"></i>
                                <span id="status-text-{{ $license->id }}">{{ $license->status == 1 ? 'Active' : 'Inactive' }}</span>
                            </button>
                        </td>

                        <td data-label="Actions" class="text-end">
                            <div class="lic-actions">
                                @if($license->managedAccess())
                                    <button type="button" class="db-btn outline sm" data-bs-toggle="modal" data-bs-target="#accessModal{{ $license->id }}" title="Nameservers & admin access">
                                        <i class="fa-solid fa-user-shield"></i> Setup
                                    </button>
                                @endif
                                @if($license->canPaySubscription())
                                    <a href="{{ route('user.license.renew', $license->id) }}"
                                       class="db-btn sm {{ $license->needsSubscriptionPayment() ? '' : 'outline' }}"
                                       title="{{ $license->renewalSetupFee() > 0 ? 'Includes yearly setup fee ৳' . number_format($license->renewalSetupFee(), 0) : 'Pay subscription' }}">
                                        <i class="fa-solid fa-credit-card"></i> Pay ৳{{ number_format($license->renewalAmount(), 0) }}
                                    </a>
                                @elseif($license->status != 1)
                                    <a href="{{ route('user.license.renew', $license->id) }}"
                                       class="db-btn success sm" title="Renew license">
                                        <i class="fa-solid fa-rotate-right"></i> Renew
                                    </a>
                                @endif

                                <button type="button" class="db-btn outline sm icon"
                                        onclick="openEditModal({{ $license->id }}, '{{ addslashes($license->domain_name) }}')"
                                        title="Edit domain">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                <button type="button" class="db-btn danger outline sm icon"
                                        onclick="openDeleteModal({{ $license->id }}, '{{ addslashes($license->domain_name) }}')"
                                        title="Delete license">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="lic-empty-cell p-0">
                            <div class="db-empty">
                                @if(request('search') || request('status'))
                                    <div class="db-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                                    <h4>No matching licenses</h4>
                                    <p>No license matches your search or filter.</p>
                                    <a href="{{ route('user.licenses') }}" class="db-btn light">View all licenses</a>
                                @else
                                    <div class="db-empty-icon"><i class="fa-solid fa-key"></i></div>
                                    <h4>You don't have any licenses yet</h4>
                                    <p>Generate a license for your domain to get started.</p>
                                    <a href="{{ route('user.license.generate.show') }}" class="db-btn"><i class="fa-solid fa-plus"></i> Generate now</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($licenses->hasPages())
        <div class="db-card-foot d-flex justify-content-center">
            <nav aria-label="License pages"><ul class="pagination mb-0">
                @if($licenses->onFirstPage())
                    <li class="page-item disabled"><span class="page-link"><i class="fa-solid fa-chevron-left"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $licenses->previousPageUrl() }}" rel="prev"><i class="fa-solid fa-chevron-left"></i></a></li>
                @endif
                @foreach(range(1, $licenses->lastPage()) as $p)
                    @if($p >= $licenses->currentPage()-2 && $p <= $licenses->currentPage()+2)
                        @if($p == $licenses->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $p }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $licenses->url($p) }}">{{ $p }}</a></li>
                        @endif
                    @endif
                @endforeach
                @if($licenses->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $licenses->nextPageUrl() }}" rel="next"><i class="fa-solid fa-chevron-right"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link"><i class="fa-solid fa-chevron-right"></i></span></li>
                @endif
            </ul></nav>
        </div>
        @endif
    </div>

    @foreach($licenses as $license)
        @php $access = $license->managedAccess(); @endphp
        @continue(!$access)
        <div class="modal fade" id="accessModal{{ $license->id }}" tabindex="-1" aria-labelledby="accessModalLabel{{ $license->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mb-0" id="accessModalLabel{{ $license->id }}"><i class="fa-solid fa-user-shield text-primary me-2"></i>{{ $access['domain'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @include('frontend.partials.subscription-access-steps', ['access' => $access])
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Edit Domain Modal --}}
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="editModalLabel"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Domain</h5>
                        <small class="db-muted">Enter the new domain name for this license and save.</small>
                    </div>
                    <button type="button" class="btn-close" onclick="closeEditModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body db-form">
                    <label for="editDomainInput">New domain name</label>
                    <input type="text" id="editDomainInput" class="form-control" placeholder="example.com">
                    <small class="db-error" id="editDomainError" style="display:none;"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="db-btn light" onclick="closeEditModal()">Cancel</button>
                    <button type="button" class="db-btn" id="saveEditBtn" onclick="saveEdit()">
                        <i class="fa-solid fa-floppy-disk"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirm Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="deleteModalLabel"><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Delete this license?</h5>
                        <small class="db-muted">This action cannot be undone.</small>
                    </div>
                    <button type="button" class="btn-close" onclick="closeDeleteModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="lic-delete-target">
                        <i class="fa-solid fa-globe"></i>
                        <strong id="deleteDomainName"></strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="db-btn light" onclick="closeDeleteModal()">Cancel</button>
                    <button type="button" class="db-btn danger" id="confirmDeleteBtn" onclick="confirmDelete()">
                        <i class="fa-solid fa-trash"></i> Yes, delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="lic-toast" id="toastMsg" role="status" aria-live="polite">
        <i class="fa-solid fa-circle-check toast-icon"></i>
        <span id="toastText"></span>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';
let currentEditId   = null;
let currentDeleteId = null;

function licModal(id) {
    return bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
}

/* Toast */
function showToast(msg, type = 'success') {
    const t = document.getElementById('toastMsg');
    const icon = t.querySelector('.toast-icon');
    document.getElementById('toastText').textContent = msg;
    t.className = 'lic-toast show ' + type;
    icon.className = 'fa-solid toast-icon ' + (type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => t.classList.remove('show'), 3500);
}

/* Copy key */
function copyKey(key, id) {
    navigator.clipboard.writeText(key).then(() => {
        const icon = document.getElementById('copy-icon-' + id);
        icon.className = 'fa-solid fa-check';
        icon.style.color = '#16a34a';
        setTimeout(() => { icon.className = 'fa-regular fa-copy'; icon.style.color = ''; }, 2000);
        showToast('License key copied to clipboard.');
    });
}

/* Status toggle */
function toggleStatus(id) {
    const btn = document.getElementById('status-btn-' + id);
    btn.disabled = true;

    fetch('{{ url("/user/license/toggle-status") }}/' + id, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            const isActive = data.new_status == 1;
            btn.className = 'db-badge no-dot ' + (isActive ? 'success' : 'danger');
            document.getElementById('status-icon-' + id).className = 'fa-solid ' + (isActive ? 'fa-circle-check' : 'fa-circle-xmark');
            document.getElementById('status-text-' + id).textContent = isActive ? 'Active' : 'Inactive';
            showToast(data.message, 'success');
        } else {
            showToast('Could not change the status.', 'error');
        }
    })
    .catch(() => showToast('Server error. Please try again.', 'error'))
    .finally(() => { btn.disabled = false; });
}

/* Edit modal */
function openEditModal(id, domain) {
    currentEditId = id;
    document.getElementById('editDomainInput').value = domain;
    document.getElementById('editDomainError').style.display = 'none';
    licModal('editModal').show();
}
function closeEditModal() {
    licModal('editModal').hide();
    currentEditId = null;
}
function saveEdit() {
    const domain  = document.getElementById('editDomainInput').value.trim();
    const errEl   = document.getElementById('editDomainError');
    const saveBtn = document.getElementById('saveEditBtn');

    if (!domain) { errEl.textContent = 'Domain name is required.'; errEl.style.display = 'block'; return; }
    errEl.style.display = 'none';
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

    fetch('{{ url("/user/license/update") }}/' + currentEditId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ domain_name: domain })
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            const cell = document.getElementById('domain-display-' + currentEditId);
            if (cell) {
                cell.querySelector('span').textContent = domain;
                const link = cell.querySelector('a');
                if (link) link.href = 'http://' + domain;
            }
            closeEditModal();
            showToast(data.message, 'success');
        } else {
            errEl.textContent = data.errors?.domain_name?.[0] ?? data.message ?? 'Update failed.';
            errEl.style.display = 'block';
        }
    })
    .catch(() => { errEl.textContent = 'Server error. Please try again.'; errEl.style.display = 'block'; })
    .finally(() => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save';
    });
}

/* Delete modal */
function openDeleteModal(id, domain) {
    currentDeleteId = id;
    document.getElementById('deleteDomainName').textContent = domain;
    licModal('deleteModal').show();
}
function closeDeleteModal() {
    licModal('deleteModal').hide();
    currentDeleteId = null;
}
function confirmDelete() {
    const btn = document.getElementById('confirmDeleteBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Deleting...';

    fetch('{{ url("/user/license/delete") }}/' + currentDeleteId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            const row = document.getElementById('row-' + currentDeleteId);
            if (row) { row.style.transition = '.3s'; row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
            closeDeleteModal();
            showToast(data.message, 'success');
        } else {
            showToast('Could not delete the license.', 'error');
        }
    })
    .catch(() => showToast('Server error. Please try again.', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-trash"></i> Yes, delete';
    });
}

document.getElementById('editModal').addEventListener('shown.bs.modal', function () {
    document.getElementById('editDomainInput').focus();
});
document.getElementById('editDomainInput').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); saveEdit(); }
});
</script>
@endpush
