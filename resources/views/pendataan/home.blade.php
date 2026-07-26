@extends('layouts.pendataan')

@section('title', 'Pendataan UMKM')

@section('content')
    <section class="scan-page">
        <p class="eyebrow">Pendataan UMKM</p>
        <h1 class="brand scan-title">Scan barcode</h1>
        <p class="lead scan-lead">
            Arahkan kamera HP ke QR di bawah.
            Pastikan HP terhubung Wi‑Fi yang sama dengan laptop (bukan data seluler).
        </p>

        <div class="qr-poster scan-qr">
            <div class="qr-frame">
                {!! $qrSvg !!}
            </div>
            <p class="scan-hint">Scan untuk melihat data UMKM</p>
            <p class="hint" style="margin-top:0.85rem;word-break:break-all">
                Atau ketik di HP:<br>
                <strong>{{ $daftarUrl }}</strong>
            </p>
        </div>
    </section>
@endsection
