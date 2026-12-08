@extends('duty.layout')
@section('title', 'Panel Guru Piket')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Panel Guru Piket</h1>
        <p class="text-secondary mb-0">{{ auth()->user()->name }} · {{ $today->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="{{ route('admin.index') }}">Dashboard</a>
        <a class="btn btn-primary" href="{{ route('scanner') }}">Buka Pemindai QR</a>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-outline-secondary">Keluar</button>
        </form>
    </div>
</div>
@if(session('status'))
    <div class="alert alert-success" role="status">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
<section class="card card-body">
    <h2 class="h5">Absensi Hari Ini</h2>
    @if($closed)
        <p class="mb-0">Sekolah sedang libur. Pencatatan absensi ditutup.</p>
    @else
    <form method="get" action="{{ route('duty.index') }}" class="mb-3">
        <label class="form-label" for="studentSearch">Cari siswa</label>
        <div class="d-flex gap-2">
            <input class="form-control" type="search" name="search" id="studentSearch" value="{{ $search }}" placeholder="Nama atau NIS">
            <button class="btn btn-outline-primary">Cari</button>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama Siswa</th><th>Kelas</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Ubah Keterangan</th></tr></thead>
            <tbody>
            @forelse($students as $student)
                @php
                    $record = $student->attendances->first();
                    $status = $record?->status;
                @endphp
                <tr>
                    <td>{{ $student->name }}<div class="small text-secondary">{{ $student->nis }}</div></td>
                    <td>{{ $student->schoolClass->name }}</td>
                    <td>{{ in_array($status, ['HADIR', 'TERLAMBAT'], true) ? substr($record->entry_time, 0, 5) : '—' }}</td>
                    <td>{{ $record?->exit_time ? substr($record->exit_time, 0, 5) : '—' }}</td>
                    <td>{{ $status ? ucfirst(strtolower($status)) : 'Belum absen' }}</td>
                    <td>
                        @if(!$record?->exit_time && in_array($status, [null, 'IZIN', 'SAKIT'], true))
                            <form method="post" action="{{ route('duty.attendance.update', $student) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="attendance_date" value="{{ $today->toDateString() }}">
                                <select class="form-select form-select-sm w-auto" name="status" aria-label="Keterangan absensi {{ $student->name }}" required>
                                    <option value="" @selected(!$status) disabled>Pilih</option>
                                    <option value="IZIN" @selected($status === 'IZIN')>Izin</option>
                                    <option value="SAKIT" @selected($status === 'SAKIT')>Sakit</option>
                                </select>
                                <button class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-secondary">Tidak ada siswa yang sesuai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $students->links('pagination::simple-bootstrap-5') }}
    @endif
</section>
@endsection
