@extends('layouts.dashboard')
@section('title', 'Profile Settings')

@php
    $pfAvatar = Auth::user()->photo
        ? asset_image('assets/images/users/'.Auth::user()->photo)
        : 'https://ui-avatars.com/api/?background=fec418&color=1e1e1e&bold=true&size=200&name=' . urlencode(Auth::user()->name ?? 'U');
@endphp

@push('styles')
<style>
    .pf-page .pf-profile { text-align: center; }
    .pf-page .pf-avatar { width: 112px; height: 112px; margin: 4px auto 16px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; box-shadow: 0 0 0 2px var(--db-brand), var(--db-shadow); background: #eef1f6; }
    .pf-page .pf-profile h4 { margin: 0 0 4px; font-size: 18px; }
    .pf-page .pf-profile .db-list { text-align: left; margin-top: 18px; }
    .pf-page .pf-photo-row { display: flex; align-items: center; gap: 16px; }
    .pf-page .pf-photo-row img { width: 64px; height: 64px; flex-shrink: 0; border-radius: 50%; object-fit: cover; background: #eef1f6; border: 2px solid var(--db-line); }
    .pf-page .pf-photo-row .form-control { min-height: 46px; padding-top: 10px; }
    .pf-page .db-card-head h3 i.pf-danger-icon { color: var(--db-danger); }
    .pf-page textarea.form-control { min-height: 90px; }
</style>
@endpush

@section('contents')
<div class="pf-page">
    <div class="db-page-head">
        <div>
            <h2>Profile settings</h2>
            <p>Update your personal details, profile photo and password.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="db-alert db-alert-danger" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Please fix the following:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="db-alert-close" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="db-card">
                <div class="db-card-body pf-profile">
                    <img id="avatar-preview" src="{{ $pfAvatar }}" class="pf-avatar" alt="{{ Auth::user()->name }}">
                    <h4>{{ Auth::user()->name }}</h4>
                    <span class="db-badge primary">Client</span>
                    <ul class="db-list">
                        <li><span>Email</span><strong>{{ Auth::user()->email ?: '—' }}</strong></li>
                        <li><span>Phone</span><strong>{{ Auth::user()->phone ?: '—' }}</strong></li>
                        <li><span>Member since</span><strong>{{ Auth::user()->created_at ? \Carbon\Carbon::parse(Auth::user()->created_at)->format('d M, Y') : '—' }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="db-form">
                @csrf
                <div class="db-card">
                    <div class="db-card-head">
                        <div>
                            <h3><i class="fa-solid fa-circle-user"></i> Personal information</h3>
                            <p>This information is used on your invoices and service accounts.</p>
                        </div>
                    </div>
                    <div class="db-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="pf-photo">Profile photo</label>
                                <div class="pf-photo-row">
                                    <img id="avatar-preview-small" src="{{ $pfAvatar }}" alt="">
                                    <div class="flex-grow-1">
                                        <input type="file" id="pf-photo" name="photo" class="form-control" accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text">Allowed formats: JPG, PNG (max 2 MB).</div>
                                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="pf-name">Full name</label>
                                <input type="text" id="pf-name" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="pf-phone">Phone number</label>
                                <input type="text" id="pf-phone" name="phone" class="form-control" value="{{ Auth::user()->phone }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="pf-email">Email address</label>
                                <input type="email" id="pf-email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="pf-address">Address</label>
                                <textarea id="pf-address" name="address" class="form-control" rows="2" placeholder="Enter your full address">{{ Auth::user()->address }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="db-card">
                    <div class="db-card-head">
                        <div>
                            <h3><i class="fa-solid fa-shield-halved pf-danger-icon"></i> Change password</h3>
                            <p>Leave both fields empty to keep your current password.</p>
                        </div>
                    </div>
                    <div class="db-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="pf-password">New password</label>
                                <input type="password" id="pf-password" name="password" class="form-control" placeholder="Leave blank to keep current" autocomplete="new-password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="pf-password-confirm">Confirm password</label>
                                <input type="password" id="pf-password-confirm" name="password_confirmation" class="form-control" placeholder="Re-enter new password" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                    <div class="db-card-foot d-flex justify-content-end">
                        <button type="submit" class="db-btn">
                            <i class="fa-solid fa-floppy-disk"></i> Save changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
                document.getElementById('avatar-preview-small').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
