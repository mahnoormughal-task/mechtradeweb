@extends('layouts.auth-theme')

@section('content')
    <!-- Floating Terminal Label -->
    <div class="floating-label reveal active" style="margin-top: clamp(2rem, 5vh, 5rem); margin-bottom: 2rem; z-index: 20;">
        Terminal Access</div>

    <div class="auth-card-glass reveal active">
        <div class="auth-header">
            <h2>Secure <span style="color: var(--primary-color);">Login</span></h2>
            <p>Interface for verified industrial entities</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-form-group">
                <label>{{ __('Identity / Email') }}</label>
                <div class="auth-input-wrapper">
                    <i class="fas fa-id-card"></i>
                    <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email"
                        value="{{ old('email') }}" placeholder="terminal@company.com" required autocomplete="email"
                        autofocus>
                </div>
                @error('email')
                    <span class="invalid-feedback" role="alert"
                        style="display: block; color: #ff4d4d; font-size: 0.8rem; margin-top: 5px;">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="auth-form-group">
                <label>{{ __('Access Key') }}</label>
                <div class="auth-input-wrapper">
                    <i class="fas fa-key"></i>
                    <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password"
                        placeholder="••••••••" required autocomplete="current-password">
                    <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"></i>
                </div>
                @error('password')
                    <span class="invalid-feedback" role="alert"
                        style="display: block; color: #ff4d4d; font-size: 0.8rem; margin-top: 5px;">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="auth-actions">
                <label class="remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('Keep Session Active') }}</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">{{ __('Reset Key?') }}</a>
                @endif
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border-radius: 12px; padding: 1.1rem;">
                {{ __('Initialize Session') }}
            </button>

            <div class="auth-switch">
                {{ __('No authorization?') }} <a href="{{ route('register') }}">{{ __('Request Access') }}</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePasswordVisibility(id, icon) {
            const el = document.getElementById(id);
            if (el.type === 'password') {
                el.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                el.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
@endpush