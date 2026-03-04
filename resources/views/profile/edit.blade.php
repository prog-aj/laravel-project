@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-user-edit" style="color:var(--cics-red);margin-right:8px;"></i>Edit Profile</h1>
        <p>Update your personal information and password</p>
    </div>
    <a href="{{ route('profile.show') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Profile
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start;max-width:900px;margin:0 auto;">

    {{-- LEFT: Update Profile Info --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-user" style="color:var(--cics-red);"></i> Personal Information</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label">Full Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', $user->name) }}"
                        required autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Student Number <span class="required">*</span></label>
                    <input
                        type="text"
                        name="student_number"
                        class="form-control {{ $errors->has('student_number') ? 'is-invalid' : '' }}"
                        value="{{ old('student_number', $user->student_number) }}"
                        placeholder="e.g. 23-71021"
                        maxlength="8"
                        oninput="formatStudentNumber(this)"
                        required
                    >
                    <p style="font-size:0.75rem;color:#9CA3AF;margin-top:4px;">
                        <i class="fas fa-info-circle"></i> Format: YY-NNNNN (e.g. 23-71021)
                    </p>
                    @error('student_number')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address <span class="required">*</span></label>
                    <input
                        type="email"
                        name="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    {{-- RIGHT: Change Password + Danger Zone --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Change Password --}}
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-lock" style="color:var(--cics-red);"></i> Change Password</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label class="form-label">Current Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                required
                            >
                            <button type="button" onclick="togglePassword('current_password', 'eye1')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#9CA3AF;cursor:pointer;">
                                <i class="fas fa-eye" id="eye1"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input
                                type="password"
                                name="password"
                                id="new_password"
                                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                required
                            >
                            <button type="button" onclick="togglePassword('new_password', 'eye2')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#9CA3AF;cursor:pointer;">
                                <i class="fas fa-eye" id="eye2"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="confirm_password"
                                class="form-control"
                                required
                            >
                            <button type="button" onclick="togglePassword('confirm_password', 'eye3')"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#9CA3AF;cursor:pointer;">
                                <i class="fas fa-eye" id="eye3"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card" style="border:1.5px solid #FEE2E2;">
            <div class="card-header" style="background:#FFF5F5;">
                <h2><i class="fas fa-exclamation-triangle" style="color:#DC2626;"></i> Danger Zone</h2>
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;color:#6B7280;margin-bottom:1rem;line-height:1.6;">
                    Once you delete your account, all of your tasks and data will be permanently removed.
                    This action cannot be undone.
                </p>

                <button
                    type="button"
                    class="btn btn-danger"
                    style="width:100%;justify-content:center;"
                    onclick="document.getElementById('deleteModal').style.display='flex'">
                    <i class="fas fa-trash"></i> Delete My Account
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Delete Account Modal --}}
<div id="deleteModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;padding:1rem;">
    <div style="background:white;border-radius:16px;padding:2rem;max-width:420px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="width:60px;height:60px;background:#FEE2E2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:#DC2626;">
                <i class="fas fa-trash"></i>
            </div>
            <h3 style="font-size:1.1rem;font-weight:700;color:#1A1A2E;margin-bottom:8px;">Delete Account</h3>
            <p style="font-size:0.85rem;color:#6B7280;line-height:1.6;">
                Are you sure? This will permanently delete your account and all your tasks. Enter your password to confirm.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <div class="form-group">
                <label class="form-label">Enter Your Password <span class="required">*</span></label>
                <input
                    type="password"
                    name="password"
                    class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Enter your current password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:10px;margin-top:1rem;">
                <button
                    type="button"
                    class="btn btn-secondary"
                    style="flex:1;justify-content:center;"
                    onclick="document.getElementById('deleteModal').style.display='none'">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function formatStudentNumber(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '-' + value.substring(2, 7);
        }
        input.value = value;
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });

    // Auto open delete modal if there are password errors (from failed delete attempt)
    @if($errors->has('password'))
        document.getElementById('deleteModal').style.display = 'flex';
    @endif
</script>

@endsection