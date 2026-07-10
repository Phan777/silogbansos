<x-guest-layout>

    @if (session('status'))
        <div class="alert alert-success alert-custom">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-custom">
            <i class="ti ti-alert-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label-custom" for="email">Alamat Email</label>
            <div class="input-icon-wrapper">
                <i class="ti ti-mail icon-left"></i>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control form-control-custom"
                    placeholder="nama@email.com"
                >
            </div>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label-custom" for="password">Kata Sandi</label>
            <div class="input-icon-wrapper">
                <i class="ti ti-lock icon-left"></i>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="form-control form-control-custom"
                    placeholder="Masukkan kata sandi"
                    style="padding-right:38px"
                >
                <button type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="toggleBtn"
                        title="Lihat/sembunyikan kata sandi">
                    <i class="ti ti-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>

        {{-- Remember + Forgot --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check form-check-custom">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember_me"
                >
                <label class="form-check-label" for="remember_me">
                    Ingat saya
                </label>
            </div>

            @if (Route::has('password.request'))
                <a class="link-forgot" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        {{-- Tombol Login --}}
        <button type="submit" class="btn-login-custom">
            <i class="ti ti-login-2"></i> Masuk
        </button>

    </form>

    {{--
        PENTING: script ditaruh DI DALAM slot <x-guest-layout> ini (bukan lewat
        @push('scripts') di luar komponen). @push butuh @stack('scripts') yang
        cocok di dalam template guest-layout supaya muncul -- kalau layout-nya
        nggak punya stack itu, script jadi nggak pernah ke-render sama sekali.
        Menaruh langsung di sini lebih aman karena ikut ke-render sebagai
        bagian dari $slot komponen, nggak peduli struktur guest-layout-nya.
    --}}
    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('toggleIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('ti-eye');
            icon.classList.add('ti-eye-off');
        } else {
            input.type = 'password';
            icon.classList.remove('ti-eye-off');
            icon.classList.add('ti-eye');
        }
    }
    </script>

</x-guest-layout>