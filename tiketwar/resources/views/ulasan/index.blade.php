@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Ulasan Konser</h2>
        <span class="badge bg-primary">
            Total: {{ $ulasans->total() }} ulasan
        </span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($ulasans->isEmpty())
        <div class="alert alert-info">
            Belum ada ulasan konser.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Konser</th>
                        <th>Nama Pemesan</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($ulasans as $index => $ulasan)
                        <tr>
                            <td>{{ $ulasans->firstItem() + $index }}</td>
                            <td>
                                {{ $ulasan->pesanan?->konser?->nama ?? 'Konser tidak ditemukan' }}
                            </td>
                            <td>
                                {{ $ulasan->pesanan?->nama_pemesan ?? '-' }}
                            </td>
                            <td>
                                <span class="text-warning">
                                    {{ str_repeat('★', $ulasan->rating) }}
                                    {{ str_repeat('☆', 5 - $ulasan->rating) }}
                                </span>
                                ({{ $ulasan->rating }}/5)
                            </td>
                            <td>{{ $ulasan->komentar }}</td>
                            <td>
                                {{ $ulasan->created_at?->format('d-m-Y H:i') }}
                            </td>
                            <td>
                                <form
                                    action="{{ route('admin.ulasan.destroy', $ulasan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $ulasans->links() }}
    @endif
</div>
@endsection
