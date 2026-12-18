@extends('layouts.main')

@section('title', 'Log Aktivitas Admin')

@section('content')

<h1 class="mb-2">Log Aktivitas Admin</h1>

<p class="text-muted mb-4">
    Riwayat aktivitas admin hanya dapat dilihat, tidak dapat diubah atau dihapus.
</p>

<form action="{{ route('log-aktivitas-admin.index') }}" method="GET" class="row g-3 mb-4">

    <div class="col-md-6">
        <label for="search" class="form-label">Cari Aktivitas</label>
        <input type="text"
               name="search"
               id="search"
               class="form-control"
               placeholder="Cari nama admin atau aktivitas..."
               value="{{ $search }}">
    </div>

    <div class="col-md-3">
        <label for="aksi" class="form-label">Jenis Aktivitas</label>
        <select name="aksi" id="aksi" class="form-select">
            <option value="">Semua Aktivitas</option>

            @foreach ($daftarAksi as $item)
                <option value="{{ $item }}" @selected($aksi === $item)>
                    {{ $item }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('log-aktivitas-admin.index') }}" class="btn btn-outline-secondary">
            Reset
        </a>
    </div>

</form>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Waktu (WIB)</th>
                <th>Admin</th>
                <th>Aktivitas</th>
                <th>Objek</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarLog as $log)
                <tr>
                    <td>{{ $daftarLog->firstItem() + $loop->index }}</td>

                    <td>
                        {{ $log->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i:s') }}
                    </td>

                    <td>{{ $log->nama_admin }}</td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $log->aksi }}
                        </span>
                    </td>

                    <td>
                        {{ $log->objek }}

                        @if ($log->objek_id !== null)
                            #{{ $log->objek_id }}
                        @endif
                    </td>

                    <td>{{ $log->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada aktivitas yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Total: {{ $daftarLog->total() }} aktivitas
    </small>

    <div>
        @if ($daftarLog->previousPageUrl())
            <a href="{{ $daftarLog->previousPageUrl() }}"
               class="btn btn-sm btn-outline-secondary">
                Sebelumnya
            </a>
        @endif

        @if ($daftarLog->nextPageUrl())
            <a href="{{ $daftarLog->nextPageUrl() }}"
               class="btn btn-sm btn-outline-primary">
                Berikutnya
            </a>
        @endif
    </div>
</div>

@endsection
