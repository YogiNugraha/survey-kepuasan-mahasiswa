<x-guest-layout>

    <div class="form-header">
        <h1>Selamat Datang</h1>
        <p>Masuk ke panel admin untuk mengelola kuesioner.</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="alert-status">
            <i class="fas fa-info-circle mr-1"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-input {{ $errors->get('email') ? 'is-invalid' : '' }}" placeholder="admin@example.com"
                    required autofocus autocomplete="username">
            </div>
            @if ($errors->get('email'))
                <div class="invalid-feedback">
                    @foreach ($errors->get('email') as $message)
                        <span>{{ $message }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input id="password" type="password" name="password"
                    class="form-input {{ $errors->get('password') ? 'is-invalid' : '' }}" placeholder="••••••••"
                    required autocomplete="current-password">
            </div>
            @if ($errors->get('password'))
                <div class="invalid-feedback">
                    @foreach ($errors->get('password') as $message)
                        <span>{{ $message }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Remember Me --}}
        {{-- <div class="form-check">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Ingat saya di perangkat ini</label>
        </div> --}}

        {{-- Actions --}}
        <div class="form-footer">
            {{-- @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link-muted">
                    Lupa password?
                </a>
            @endif --}}

            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </div>

    </form>

</x-guest-layout>
