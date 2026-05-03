@extends('layouts.app')

@section('content')
<div class="container-fluid" data-aos="fade-up">
    <div class="mb-4">
        <h3 class="fw-bold"><i class="fas fa-users-cog me-2 text-primary"></i> Manajemen Pengguna</h3>
        <p class="text-muted">Kelola hak akses pengguna sistem informasi laboratorium.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Nama & Email</th>
                            <th>Role Saat Ini</th>
                            <th>Ubah Hak Akses</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="rounded-circle me-3" width="40">
                                    <div>
                                        <div class="fw-bold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-danger-subtle text-danger px-3 rounded-pill">Administrator</span>
                                @elseif($user->role == 'laboran')
                                    <span class="badge bg-primary-subtle text-primary px-3 rounded-pill">Laboran</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 rounded-pill">Peminjam</span>
                                @endif
                            </td>
                            <td>
                                <form action="/users/{{ $user->id }}/role" method="POST" class="d-flex gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="form-select form-select-sm rounded-3" style="max-width: 150px;">
                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Peminjam</option>
                                        <option value="laboran" {{ $user->role == 'laboran' ? 'selected' : '' }}>Laboran</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button class="btn btn-sm btn-dark rounded-3">Update</button>
                                </form>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="delete-form">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-light border text-danger btn-delete">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.onclick = function() {
            Swal.fire({
                title: 'Hapus User?',
                text: "User ini tidak akan bisa login lagi ke sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus Akun!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) this.closest('.delete-form').submit();
            });
        }
    });
</script>
@endsection