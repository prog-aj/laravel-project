<x-guest-layout>
    <div style="text-align:center;margin-bottom:2rem;">
        <div style="width:60px;height:60px;background:linear-gradient(135deg,#9A0D18,#C0111F);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:1.6rem;color:white;margin-bottom:1rem;box-shadow:0 4px 20px rgba(192,17,31,0.35);">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1 style="font-size:1.4rem;font-weight:800;color:#1A1A2E;margin:0 0 4px;">Create Account</h1>
        <p style="font-size:0.8rem;color:#9CA3AF;margin:0;">Join the Student Task Management System</p>
    </div>

    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:12px 16px;margin-bottom:1.25rem;font-size:0.82rem;color:#1D4ED8;display:flex;gap:8px;align-items:flex-start;">
        <i class="fas fa-info-circle" style="margin-top:2px;flex-shrink:0;"></i>
        <span>After registering, your account must be <strong>approved by an administrator</strong> before you can log in.</span>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Full Name --}}
        <div class="form-group">
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name"
                placeholder="e.g. Juan Dela Cruz" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Student Number --}}
        <div class="form-group" style="margin-top:1rem;">
            <x-input-label for="student_number" :value="__('Student Number')" />
            <div style="position:relative;">
                <x-text-input
                    id="student_number"
                    class="block mt-1 w-full"
                    type="text"
                    name="student_number"
                    :value="old('student_number')"
                    required
                    placeholder="e.g. 23-71021"
                    maxlength="8"
                    pattern="[0-9]{2}-[0-9]{5}"
                    oninput="formatStudentNumber(this)"
                />
            </div>
            <p style="font-size:0.75rem;color:#9CA3AF;margin-top:4px;">
                <i class="fas fa-info-circle"></i> Format: YY-NNNNN (e.g. 23-71021)
            </p>
            <x-input-error :messages="$errors->get('student_number')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div class="form-group" style="margin-top:1rem;">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autocomplete="username"
                placeholder="e.g. juandelacruz@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div class="form-group" style="margin-top:1rem;">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div class="form-group" style="margin-top:1rem;">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;margin-top:1.25rem;">
            <i class="fas fa-user-plus"></i> {{ __('Register') }}
        </button>

        <p style="text-align:center;margin-top:1.25rem;font-size:0.85rem;color:#6B7280;">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#C0111F;font-weight:600;text-decoration:none;">Log in here</a>
        </p>
    </form>

    <script>
        function formatStudentNumber(input) {
            // Remove all non-digits
            let value = input.value.replace(/\D/g, '');

            // Auto-insert dash after 2 digits
            if (value.length > 2) {
                value = value.substring(0, 2) + '-' + value.substring(2, 7);
            }

            input.value = value;
        }
    </script>
</x-guest-layout>