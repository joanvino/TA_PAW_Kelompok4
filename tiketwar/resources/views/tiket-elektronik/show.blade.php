@extends('layouts.main')

@section('title', 'Tiket Elektronik')

@section('content')

<div class="d-flex justify-content-between
            align-items-center mb-4">

    <h1>Tiket Elektronik</h1>

    <a href="{{ route('pesanan.index') }}"
       class="btn btn-outline-secondary">
        Kembali
    </a>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="card-title">
            Informasi Pesanan
        </h5>

        <p class="mb-1">
            <strong>Nama Pemesan:</strong>
            {{ $pesanan->nama_pemesan }}
        </p>

        <p class="mb-1">
            <strong>Email:</strong>
            {{ $pesanan->email }}
        </p>

        <p class="mb-1">
            <strong>Jumlah Tiket:</strong>
            {{ $pesanan->jumlah }}
        </p>

        <p class="mb-0">
            <strong>Status Pembayaran:</strong>
            <span class="badge bg-success">
                Lunas
            </span>
        </p>

    </div>

</div>

<div class="row">

    @forelse ($pesanan->tiketElektroniks as $tiket)

        <div class="col-md-6 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-header bg-primary text-white">

                    <div class="d-flex justify-content-between">

                        <strong>TiketWar</strong>

                        <span>E-Ticket</span>

                    </div>

                </div>

                <div class="card-body">

                    <h4 class="card-title">
                        {{ $pesanan->konser->nama }}
                    </h4>

                    <p class="mb-1">
                        <strong>Lokasi:</strong>
                        {{ $pesanan->konser->kota }}
                    </p>

                    <p class="mb-1">
                        <strong>Tanggal:</strong>
                        {{ \Illuminate\Support\Carbon::parse(
                            $pesanan->konser->tanggal
                        )->format('d-m-Y') }}
                    </p>

                    <p>
                        <strong>Pemesan:</strong>
                        {{ $pesanan->nama_pemesan }}
                    </p>

                    <hr>

                    <div class="text-center py-3">

                        <p class="text-muted mb-2">

                            Tiket {{ $tiket->nomor_tiket }}
                            dari {{ $pesanan->jumlah }}

                        </p>

                        <h4 class="fw-bold text-primary text-break">

                            {{ $tiket->kode_tiket }}

                        </h4>

                        @if ($tiket->checked_in_at)

                            <span class="badge bg-secondary">
                                Sudah Digunakan
                            </span>

                            <p class="small text-muted mt-2">

                                Check-in:
                                {{ $tiket->checked_in_at
                                    ->format('d-m-Y H:i:s') }}

                            </p>

                        @else

                            <span class="badge bg-success">
                                Belum Digunakan
                            </span>

                        @endif

                    </div>

                </div>

                <div class="card-footer text-center">

                    <small class="text-muted">
                        Tunjukkan kode tiket kepada petugas
                        saat check-in.
                    </small>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-warning">
                Tiket elektronik belum tersedia.
            </div>

        </div>

    @endforelse

</div>

@endsection