<x-guest-layout>
    <div class="auth-container" data-aos="zoom-in" data-aos-duration="800">
        <!-- Sisi Kiri: Branding (Konsisten dengan Login) -->
        <div class="auth-side-brand d-none d-lg-flex">
            <div class="mb-4">
                <i class="fas fa-user-plus fa-3x text-white mb-3"></i>
                <h1 class="text-white fw-bold display-5">GABUNG INV-LAB</h1>
                <div style="width: 50px; height: 5px; background: white; border-radius: 10px;"></div>
            </div>
            <h3 class="text-white fw-light opacity-90">Mulai kelola aset laboratorium dengan mudah dan terstruktur.</h3>
            <p class="text-white-50 small mt-4">Dapatkan akses penuh untuk pengajuan peminjaman, pengecekan ketersediaan alat, dan riwayat transaksi secara digital.</p>
        </div>

        <!-- Sisi Kanan: Form Register -->
        <div class="auth-side-form text-white">
            <div class="mb-4">
                <h2 class="fw-bold text-white mb-2">Daftar Akun</h2>
                <p class="text-secondary-custom">Lengkapi data diri Anda untuk bergabung.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-3">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" class="form-control" placeholder="Contoh: Faris Ris" required autofocus value="{{ old('name') }}">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-danger small" />
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email">Alamat Email</label>
                    <input id="email" type="email" name="email" class="form-control" placeholder="email@mahasiswa.com" required value="{{ old('email') }}">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-danger small" />
                </div>

                <div class="row">
                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password">Kata Sandi</label>
                        <input id="password" type="password" name="password" class="form-control" placeholder="Min. 8 Karakter" required>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-danger small" />
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="col-md-6 mb-4">
                        <label for="password_confirmation">Konfirmasi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi Sandi" required>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-danger small" />
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-submit w-100 mb-4 shadow">
                    BUAT AKUN BARU <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <!-- Link Login -->
                <p class="text-center text-secondary-custom small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-info text-decoration-none fw-bold">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>