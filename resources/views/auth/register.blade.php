@extends('layouts.auth-theme')

@section('content')
    <!-- Floating Terminal Label -->
    <div class="floating-label reveal active"
        style="margin-top: clamp(1rem, 3vh, 3rem); margin-bottom: 1.5rem; z-index: 20;">Network Entry</div>

    <div class="auth-card-glass reveal active">
        <div class="auth-header" style="margin-bottom: 1.5rem;">
            <h2>Network <span style="color: var(--primary-color);">Entry</span></h2>
            <p style="margin-bottom: 0;">Register your corporation on the grid</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-form-group">
                <label>{{ __('Entity Name') }}</label>
                <div class="auth-input-wrapper">
                    <i class="fas fa-building"></i>
                    <input id="name" type="text" class="@error('name') is-invalid @enderror" name="name"
                        value="{{ old('name') }}" placeholder="Full Legal Name" required autocomplete="name" autofocus>
                </div>
                @error('name')
                    <span class="invalid-feedback" role="alert"
                        style="display: block; color: #ff4d4d; font-size: 0.8rem; margin-top: 5px;">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="auth-form-group">
                <label>{{ __('Business Email') }}</label>
                <div class="auth-input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email"
                        value="{{ old('email') }}" placeholder="trade@company.com" required autocomplete="email">
                </div>
                @error('email')
                    <span class="invalid-feedback" role="alert"
                        style="display: block; color: #ff4d4d; font-size: 0.8rem; margin-top: 5px;">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-row auth-responsive-row">
                <div class="auth-form-group">
                    <label>{{ __('Password') }}</label>
                    <div class="auth-input-wrapper">
                        <input id="password" type="password"
                            class="auth-input-industrial @error('password') is-invalid @enderror" name="password"
                            placeholder="Min 8 chars" required autocomplete="new-password">
                        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('password', this)"
                            style="right: 1rem;"></i>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert"
                            style="display: block; color: #ff4d4d; font-size: 0.8rem; margin-top: 5px;">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="auth-form-group">
                    <label>{{ __('Confirm') }}</label>
                    <div class="auth-input-wrapper">
                        <input id="password-confirm" type="password" class="auth-input-industrial"
                            name="password_confirmation" placeholder="Repeat" required autocomplete="new-password">
                        <i class="fas fa-eye toggle-password" onclick="togglePasswordVisibility('password-confirm', this)"
                            style="right: 1rem;"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary"
                style="width: 100%; border-radius: 12px; padding: 1.1rem; margin-top: 1rem;">
                {{ __('Protocol: JOIN') }}
            </button>

            <div class="auth-switch">
                {{ __('Existing Node?') }} <a href="{{ route('login') }}">{{ __('Return to Terminal') }}</a>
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