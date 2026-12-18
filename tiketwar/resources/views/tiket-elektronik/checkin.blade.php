@extends('layouts.main')

@section('title', 'Check-in Tiket')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-7 col-lg-6">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    Check-in Tiket
                </h4>

            </div>

            <div class="card-body p-4">

                <p class="text-muted">
                    Masukkan kode tiket elektronik
                    untuk memvalidasi tiket pengunjung.
                </p>

                <form method="POST"
                      action="{{ route('tiket.prosesCheckin') }}">

                    @csrf

                    <div class="mb-3">

                        <label for="kode_tiket"
                               class="form-label">

                            Kode Tiket

                        </label>

                        <input
                            type="text"
                            name="kode_tiket"
                            id="kode_tiket"
                            class="form-control form-control-lg
                                   @error('kode_tiket') is-invalid @enderror"
                            placeholder="TKT-XXXXXXXXXXXX"
                            value="{{ old('kode_tiket') }}"
                            maxlength="32"
                            autocomplete="off"
                            required
                            autofocus
                        >

                        @error('kode_tiket')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        Validasi & Check-in

                    </button>

                </form>

                @if (session('hasil_checkin'))

                    @php
                        $hasil = session('hasil_checkin');
                    @endphp

                    <div class="alert alert-success mt-4 mb-0">

                        <h5>Check-in Berhasil!</h5>

                        <hr>

                        <p class="mb-1">

                            <strong>Nama:</strong>
                            {{ $hasil['nama'] }}

                        </p>

                        <p class="mb-1">

                            <strong>Konser:</strong>
                            {{ $hasil['konser'] }}

                        </p>

                        <p class="mb-1">

                            <strong>Kode Tiket:</strong>
                            {{ $hasil['kode'] }}

                        </p>

                        <p class="mb-0">

                            <strong>Waktu Check-in:</strong>
                            {{ $hasil['waktu'] }}

                        </p>

                    </div>

                @endif

            </div>

        </div>

        <div class="text-center mt-3">

            <a href="{{ route('pesanan.index') }}"
               class="btn btn-outline-secondary">

                Kembali ke Daftar Pesanan

            </a>

        </div>

    </div>

</div>

@endsection