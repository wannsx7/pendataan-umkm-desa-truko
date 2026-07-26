@extends('layouts.pendataan')

@section('title', $umkm->nama_usaha)

@section('content')
    <p class="eyebrow">Detail UMKM</p>
    <h1 class="brand">{{ $umkm->nama_usaha }}</h1>
    <p class="lead">{{ $umkm->nama_pemilik ?: 'Pemilik belum diisi' }}</p>

    <section class="panel">
        @php
            $badgeClass = match ($umkm->status_pendataan) {
                'bersedia' => 'badge-ok',
                'ragu' => 'badge-ragu',
                default => 'badge-gray',
            };
        @endphp

        <div class="detail-hero">
            @if ($umkm->foto)
                <img class="detail-photo" src="{{ asset('storage/'.$umkm->foto) }}" alt="{{ $umkm->nama_usaha }}">
            @else
                <div class="detail-photo" style="display:grid;place-items:center;font-family:Fraunces,serif;font-size:2.5rem;color:var(--leaf)">
                    {{ strtoupper(substr($umkm->nama_usaha, 0, 1)) }}
                </div>
            @endif

            <div>
                <span class="badge {{ $badgeClass }}">{{ $umkm->statusLabel() }}</span>
                @if ($umkm->jenis_usaha)
                    <p class="umkm-meta" style="margin-top:0.75rem">Jenis usaha: <strong>{{ $umkm->jenis_usaha }}</strong></p>
                @endif
                @if ($umkm->produk_utama)
                    <p class="umkm-meta">Produk utama: <strong>{{ $umkm->produk_utama }}</strong></p>
                @endif
                <div class="actions" style="margin-top:1rem">
                    <a class="btn btn-primary" href="{{ route('pendataan.edit', $umkm) }}">Ubah data</a>
                    <a class="btn btn-ghost" href="{{ route('umkm.daftar') }}">Kembali ke daftar</a>
                </div>
            </div>
        </div>

        <dl class="detail-grid">
            <div class="detail-field">
                <dt>No. HP</dt>
                <dd>{{ $umkm->no_hp ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>Email</dt>
                <dd>{{ $umkm->email ?: '-' }}</dd>
            </div>
            <div class="detail-field" style="grid-column:1/-1">
                <dt>Alamat</dt>
                <dd>{{ $umkm->alamat ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>Lokasi</dt>
                <dd>{{ $umkm->lokasiSingkat() ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>QRIS</dt>
                <dd>{{ $umkm->qris_aktif ? 'Sudah punya QRIS' : 'Belum ada QRIS' }}</dd>
            </div>
            <div class="detail-field">
                <dt>Instagram</dt>
                <dd>{{ $umkm->instagram ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>Facebook</dt>
                <dd>{{ $umkm->facebook ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>TikTok</dt>
                <dd>{{ $umkm->tiktok ?: '-' }}</dd>
            </div>
            <div class="detail-field">
                <dt>WhatsApp</dt>
                <dd>{{ $umkm->whatsapp ?: '-' }}</dd>
            </div>
            <div class="detail-field" style="grid-column:1/-1">
                <dt>Website</dt>
                <dd>
                    @if ($umkm->website)
                        <a href="{{ $umkm->website }}" target="_blank" rel="noopener">{{ $umkm->website }}</a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            @if ($umkm->catatan)
                <div class="detail-field" style="grid-column:1/-1">
                    <dt>Catatan</dt>
                    <dd>{{ $umkm->catatan }}</dd>
                </div>
            @endif
        </dl>

        @if ($umkm->qris_image)
            <div style="margin-top:1.25rem">
                <p class="section-title" style="margin-top:0">Gambar QRIS</p>
                <img src="{{ asset('storage/'.$umkm->qris_image) }}" alt="QRIS {{ $umkm->nama_usaha }}" style="max-width:220px;border-radius:0.9rem;border:1px solid var(--line)">
            </div>
        @endif
    </section>
@endsection
