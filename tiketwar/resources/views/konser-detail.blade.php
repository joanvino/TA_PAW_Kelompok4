@extends('layouts.main')

@section('title', $konser->nama)

@section('content')
    <!-- @if($konser['sisa'] == 0)

    @include('partials.alert', [
        'tipe' => 'danger',
        'pesan' => 'Maaf, tiket konser sudah habis!'
    ])

    @elseif($konser['sisa'] < 10)

        @include('partials.alert', [
            'tipe' => 'warning',
            'pesan' => 'Peringatan! Tiket konser hampir habis.'
        ])

    @endif -->
    
    <a href="{{ route('konser.index') }}" class="btn btn-outline-secondary mb-3">&larr; Kembali kedaftar</a>
    <div class="card">
        <div class="card-body">
            <h1 class="card-title h3">{{ $konser->nama }}</h1>
            <p class="text-muted mb-1">Promotor: {{ $konser->promotor->nama }}</p>
            <p class="text-muted mb-1">Kota: {{ $konser->kota }}</p>
            <p class="mb-1">Tanggal: {{ date('d-m-Y', strtotime($konser->tanggal)) }}</p>
            <p class="mb-1">Harga: Rp{{ number_format($konser->harga, 0, ',', '.') }}</p>
            <p>Sisa tiket: {{ $konser->sisa }}</p>
            <p>Tanggal: {{ date('d-m-Y', strtotime($konser->tanggal)) }}</p>
            @if ($konser->deskripsi)
                <div class="mb-3">
                    <h5>Deskripsi</h5>
                    <p>{{ $konser->deskripsi }}</p>
                </div>
            @endif
            
            @if ($konser->sisa > 0)
                <a href="{{ route('pesanan.create', $konser->id) }}"
                    class="btn btn-primary">War Tiket Sekarang</a>
            @else
                <button class="btn btn-secondary" disabled>Sold Out</button>
            @endif 
        </div>
    </div>
@endsection