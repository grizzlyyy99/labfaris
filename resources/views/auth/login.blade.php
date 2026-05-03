<x-guest-layout>
    <div class="auth-container" data-aos="zoom-in" data-aos-duration="800">
        <!-- Sisi Kiri: Visual/Branding -->
        <div class="auth-side-brand">
            <div class="mb-4">
                <i class="fas fa-microscope fa-3x text-white mb-3"></i>
                <h1 class="text-white fw-bold display-5">INV-LAB</h1>
                <div style="width: 50px; height: 5px; background: white; border-radius: 10px;"></div>
            </div>
            <h3 class="text-white fw-light opacity-90">Sistem Manajemen Aset & Inventaris Laboratorium.</h3>
            <p class="text-white-50 small mt-4">Platform terintegrasi untuk pelacakan, peminjaman, dan pelaporan aset secara real-time.</p>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="auth-side-form text-white">
            <div class="mb-5">
                <h2 class="fw-bold text-white mb-2">Selamat Datang</h2>
                <p class="text-secondary-custom">Silakan masuk untuk mengelola data inventaris.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email">Alamat Email</label>
                    <input id="email" type="email" name="email" class="form-control" placeholder="Masukkan email terdaftar" required autofocus>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger small" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label for="password">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-info text-decoration-none small fw-bold">Lupa Sandi?</a>
                    </div>
                    <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" required>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger small" />
                </div>

                <!-- Remember Me -->
                <div class="mb-4 form-check">
                    <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                    <label class="form-check-label small text-secondary-custom" for="remember_me">Ingat perangkat ini</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-submit w-100 mb-4">
                    Masuk Sekarang <i class="fas fa-sign-in-alt ms-2"></i>
                </button>

                <!-- Link Register -->
                <p class="text-center text-secondary-custom small">
                    Belum punya akses? <a href="{{ route('register') }}" class="text-info text-decoration-none fw-bold">Hubungi Admin / Daftar Akun</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>