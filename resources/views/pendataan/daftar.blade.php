@extends('layouts.pendataan')

@section('title', 'Daftar UMKM')

@section('content')
    <p class="eyebrow">Hasil scan / daftar publik</p>
    <h1 class="brand">UMKM yang sudah di data</h1>
    <p class="lead">
        Berikut data UMKM yang sudah tercatat. Ketuk salah satu untuk melihat detail, atau ubah datanya.
    </p>

    <section class="panel">
        <div class="toolbar">
            <form method="GET" action="{{ route('umkm.daftar') }}">
                <input
                    class="search-input"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, pemilik, jenis, lokasi..."
                >
                <select class="filter-select" name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Umkm::statusOptions() as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary btn-sm" type="submit">Filter</button>
            </form>
            <a class="btn btn-ghost btn-sm" href="{{ route('pendataan.create') }}">+ Tambah UMKM</a>
        </div>

        @if ($umkms->isEmpty())
            <div class="empty">
                <p>Belum ada data UMKM.</p>
                <a class="btn btn-primary" href="{{ route('pendataan.create') }}">Isi data pertama</a>
            </div>
        @else
            <div class="umkm-list">
                @foreach ($umkms as $item)
                    @php
                        $badgeClass = match ($item->status_pendataan) {
                            'bersedia' => 'badge-ok',
                            'ragu' => 'badge-ragu',
                            default => 'badge-gray',
                        };
                    @endphp
                    <a class="umkm-item" href="{{ route('umkm.detail', $item) }}">
                        @if ($item->foto)
                            <img class="umkm-thumb" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_usaha }}">
                        @else
                            <div class="umkm-thumb placeholder">{{ strtoupper(substr($item->nama_usaha, 0, 1)) }}</div>
                        @endif

                        <div>
                            <h3>{{ $item->nama_usaha }}</h3>
                            <p class="umkm-meta">
                                {{ $item->nama_pemilik ?: 'Pemilik belum diisi' }}
                                @if ($item->jenis_usaha) · {{ $item->jenis_usaha }} @endif
                                <br>
                                {{ $item->lokasiSingkat() ?: 'Lokasi belum diisi' }}
                            </p>
                        </div>

                        <div class="item-actions">
                            <span class="badge {{ $badgeClass }}">{{ $item->statusLabel() }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($umkms->hasPages())
                <div class="pagination">
                    @if ($umkms->onFirstPage())
                        <span>Sebelumnya</span>
                    @else
                        <a href="{{ $umkms->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="active"><span>{{ $umkms->currentPage() }} / {{ $umkms->lastPage() }}</span></span>

                    @if ($umkms->hasMorePages())
                        <a href="{{ $umkms->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span>Berikutnya</span>
                    @endif
                </div>
            @endif
        @endif
    </section>
@endsection
