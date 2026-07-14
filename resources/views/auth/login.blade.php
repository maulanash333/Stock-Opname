<x-guest-layout>
    <x-slot name="title">Login</x-slot>

    @if (session('status'))
        <div style="background:#e8f5e9; color:#2e7d32; padding:10px 14px; border-radius:8px; font-size:13px; margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@stockopname.com" />
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="password" />
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="checkbox-group">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Ingat saya</label>
        </div>

        <button type="submit" class="btn-primary">
            <span class="material-symbols-outlined" style="font-size:20px">login</span> Masuk
        </button>

        <div class="auth-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>

        @if (Route::has('password.request'))
            <div class="auth-link" style="margin-top:8px;">
                <a href="{{ route('password.request') }}">Lupa password?</a>
            </div>
        @endif
    </form>
</x-guest-layout>
