@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-title">
        <h1><i class="fas fa-user-shield" style="color:var(--cics-red);margin-right:8px;"></i>Admin Profile</h1>
        <p>Manage your account information and password</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;max-width:900px;margin:0 auto;">

    {{-- Profile Info Card --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-id-card" style="color:var(--cics-red);"></i> Account Information</h2>
        </div>
        <div class="card-body">

            {{-- Avatar --}}
            <div style="text-align:center;margin-bottom:1.5rem;">
                <div style="width:72px;height:72px;background:linear-gradient(135deg,#9A0D18,#C0111F);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:1.8rem;color:white;font-weight:800;box-shadow:0 4px 16px rgba(192,17,31,0.3);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div style="margin-top:10px;">
                    <span style="background:#FFF0F1;color:var(--cics-red);font-size:0.72rem;font-weight:700;padding:3px 12px;border-radius:20px;border:1px solid var(--cics-red-border);">
                        <i class="fas fa-shield-alt"></i> ADMINISTRATOR
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.info') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label">Full Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="background:#F9FAFB;border-radius:9px;padding:12px;margin-bottom:1.25rem;font-size:0.82rem;color:#6B7280;">
                    <i class="fas fa-clock" style="color:#9CA3AF;"></i>
                    Member since {{ $user->created_at->format('F d, Y') }}
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-save"></i> Update Information
                </button>
            </form>
        </div>
    </div>

    {{-- Change Password Card --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-lock" style="color:var(--cics-red);"></i> Change Password</h2>
        </div>
        <div class="card-body">

            <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:9px;padding:12px 14px;margin-bottom:1.25rem;font-size:0.82rem;color:#1D4ED8;display:flex;gap:8px;align-items:flex-start;">
                <i class="fas fa-info-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>Choose a strong password with at least 8 characters including letters and numbers.</span>
            </div>

            <form method="POST" action="{{ route('admin.profile.password') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label">Current Password <span class="required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="current_password" id="current_password"
                            class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                            placeholder="Enter your current password">
                        <button type="button" onclick="togglePassword('current_password', 'eye1')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:0.9rem;">
                            <i id="eye1" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">New Password <span class="required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="new_password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Enter new password">
                        <button type="button" onclick="togglePassword('new_password', 'eye2')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:0.9rem;">
                            <i id="eye2" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm New Password <span class="required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirmation" id="confirm_password"
                            class="form-control"
                            placeholder="Confirm new password">
                        <button type="button" onclick="togglePassword('confirm_password', 'eye3')"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9CA3AF;font-size:0.9rem;">
                            <i id="eye3" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-key"></i> Update Password
                </button>
            </form>
        </div>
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
</script>

@endsection