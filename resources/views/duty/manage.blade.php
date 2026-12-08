@extends('duty.layout')
@section('title', 'Guru Piket')

@section('content')
<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <h1 class="h3 mb-0">Guru Piket</h1>
    <a class="btn btn-outline-primary" href="{{ route('admin.index') }}">Dashboard</a>
</div>
@if(session('status'))
    <div class="alert alert-success" role="status">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
<div class="row g-3 mb-3">
    <section class="col-lg-4">
        <form class="card card-body h-100" method="post" action="{{ route('admin.duty.store') }}">
            @csrf
            <h2 class="h5 mb-3">Tambah Akun</h2>
            <label class="form-label" for="teacherName">Nama</label>
            <input class="form-control mb-3" id="teacherName" name="name" value="{{ old('name') }}" maxlength="255" required>
            <label class="form-label" for="teacherEmail">Email</label>
            <input class="form-control mb-3" id="teacherEmail" name="email" type="email" value="{{ old('email') }}" maxlength="255" required>
            <label class="form-label" for="teacherPassword">Kata sandi (minimal 8 karakter)</label>
            <input class="form-control mb-3" id="teacherPassword" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <label class="form-label" for="teacherConfirmation">Ulangi kata sandi</label>
            <input class="form-control mb-3" id="teacherConfirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            <button class="btn btn-primary">Buat Akun</button>
        </form>
    </section>
    <section class="col-lg-8">
        <div class="card card-body h-100">
            <h2 class="h5">Daftar Akun</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->name }}</td><td>{{ $teacher->email }}</td>
                            <td>{{ $teacher->duty_teacher_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="post" action="{{ route('admin.duty.update', $teacher) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="active" value="{{ $teacher->duty_teacher_active ? 0 : 1 }}">
                                        <button class="btn btn-sm btn-outline-primary">{{ $teacher->duty_teacher_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="post" action="{{ route('admin.duty.destroy', $teacher) }}"
                                        onsubmit="return confirm('Hapus akun guru piket ini secara permanen? Catatan aktivitas akan tetap tersimpan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus Akun</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-secondary">Belum ada akun guru piket.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<section class="card card-body mb-3">
    <h2 class="h5">Riwayat Login Guru Piket</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Waktu Masuk (WIB)</th><th>Sesi</th></tr></thead>
            <tbody>
            @forelse($logins as $login)
                <tr>
                    <td>{{ $login->name }}</td><td>{{ $login->email }}</td><td>{{ $login->logged_in_at }}</td>
                    <td><a href="{{ route('admin.duty.index', ['sesi' => $login->id]) }}#aktivitas">Lihat sesi {{ $login->id }}</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">Belum ada aktivitas login.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $logins->links('pagination::simple-bootstrap-5') }}
</section>
<section class="card card-body" id="aktivitas">
    <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
        <h2 class="h5 mb-0">Riwayat Aktivitas Guru Piket</h2>
        @if($sessionFilter > 0)
            <span>Sesi {{ $sessionFilter }}</span>
            <a href="{{ route('admin.duty.index') }}#aktivitas">Lihat semua sesi</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Waktu (WIB)</th><th>Guru Piket</th><th>Sesi</th><th>Aktivitas</th><th>Rincian</th></tr></thead>
            <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td class="text-nowrap">{{ $activity->occurred_at }}</td>
                    <td>{{ $activity->teacher_name }}<div class="small text-secondary">{{ $activity->teacher_email }}</div></td>
                    <td><a href="{{ route('admin.duty.index', ['sesi' => $activity->login_id]) }}#aktivitas">{{ $activity->login_id }}</a></td>
                    <td>{{ $activity->action }}</td><td>{{ $activity->details ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-secondary">Belum ada catatan aktivitas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $activities->fragment('aktivitas')->links('pagination::simple-bootstrap-5') }}
</section>
@endsection
