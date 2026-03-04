<x-guest-layout>
    <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:60px;height:60px;background:linear-gradient(135deg,#9A0D18,#C0111F);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:1.6rem;color:white;margin-bottom:1rem;box-shadow:0 4px 20px rgba(192,17,31,0.35);">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h1 style="font-size:1.4rem;font-weight:800;color:#1A1A2E;margin:0 0 4px;">Student Task Manager</h1>
        <p style="font-size:0.8rem;color:#9CA3AF;margin:0;">College of Information and Computing Sciences</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if(session('error'))
        <div style="background:#FFF0F1;border:1px solid #F5C6C9;border-radius:10px;padding:12px 16px;margin-bottom:1.25rem;font-size:0.85rem;color:#9A0D18;display:flex;gap:8px;align-items:center;">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-group" style="margin-top:1rem;">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin:1rem 0;">
            <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;color:#6B7280;cursor:pointer;">
                <input type="checkbox" name="remember" style="accent-color:#C0111F;">
                {{ __('Remember me') }}
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="font-size:0.82rem;color:#C0111F;text-decoration:none;font-weight:500;">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;">
            <i class="fas fa-sign-in-alt"></i> {{ __('Log in') }}
        </button>

        @if (Route::has('register'))
            <p style="text-align:center;margin-top:1.25rem;font-size:0.85rem;color:#6B7280;">
                Don't have an account?
                <a href="{{ route('register') }}" style="color:#C0111F;font-weight:600;text-decoration:none;">Register here</a>
            </p>
        @endif
    </form>
</x-guest-layout>