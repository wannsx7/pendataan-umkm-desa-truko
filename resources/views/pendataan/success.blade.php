@extends('layouts.pendataan')

@section('title', 'Data tersimpan')

@section('content')
    <p class="eyebrow">Berhasil</p>
    <h1 class="brand">Data tersimpan</h1>
    <p class="lead">
        {{ session('success', 'Terima kasih. Data UMKM sudah masuk sistem.') }}
        Simpan QR di bawah untuk membuka detail UMKM ini lewat scan.
    </p>

    <section class="panel">
        <h2 style="margin:0 0 0.35rem;font-family:'Fraunces',serif;font-size:1.35rem">{{ $umkm->nama_usaha }}</h2>
        <p style="margin:0 0 1rem;color:var(--muted)">{{ $umkm->nama_pemilik ?: 'Pemilik belum diisi' }}</p>

        @php
            $badgeClass = match ($umkm->status_pendataan) {
                'bersedia' => 'badge-ok',
                'ragu' => 'badge-ragu',
                default => 'badge-gray',
            };
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $umkm->statusLabel() }}</span>

        <div class="qr-poster" style="margin-top:1.25rem;box-shadow:none">
            <div class="qr-frame">
                {!! $qrSvg !!}
            </div>
            <h2>QR detail UMKM</h2>
            <p>Scan untuk membuka tampilan data UMKM ini.</p>
        </div>

        <div class="actions">
            <a class="btn btn-primary" href="{{ $url }}">Lihat detail</a>
            <a class="btn btn-ghost" href="{{ route('umkm.daftar') }}">Ke daftar UMKM</a>
            <a class="btn btn-ghost" href="{{ route('pendataan.create') }}">Isi UMKM baru</a>
        </div>
    </section>
@endsection
