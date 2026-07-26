@extends('layouts.pendataan')

@section('title', ($isEdit ? 'Ubah Data' : 'Isi Data').' UMKM')

@section('content')
    <p class="eyebrow">{{ $isEdit ? 'Perbarui data' : 'Formulir baru' }}</p>
    <h1 class="brand">{{ $isEdit ? 'Ubah Data UMKM' : 'Pendataan UMKM' }}</h1>
    <p class="lead">
        Lengkapi data usaha, lokasi, sosial media, QRIS, dan keterangan
        <strong>bersedia di data</strong> atau <strong>masih ragu</strong>. Status bisa diganti nanti.
    </p>

    @if ($errors->any())
        <div class="alert">
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        class="panel"
        method="POST"
        action="{{ $isEdit ? route('pendataan.update', $umkm) : route('pendataan.store') }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <h2 class="section-title" style="margin-top:0">Data Usaha</h2>
        <div class="field">
            <label for="nama_usaha">Nama Usaha *</label>
            <input id="nama_usaha" type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required>
        </div>
        <div class="grid-2">
            <div class="field">
                <label for="nama_pemilik">Nama Pemilik</label>
                <input id="nama_pemilik" type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}">
            </div>
            <div class="field">
                <label for="jenis_usaha">Jenis Usaha</label>
                <input id="jenis_usaha" type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $umkm->jenis_usaha) }}" placeholder="Kuliner, Fashion, dll">
            </div>
        </div>
        <div class="field">
            <label for="produk_utama">Produk Utama</label>
            <input id="produk_utama" type="text" name="produk_utama" value="{{ old('produk_utama', $umkm->produk_utama) }}">
        </div>
        <div class="grid-2">
            <div class="field">
                <label for="no_hp">No. HP</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $umkm->no_hp) }}">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $umkm->email) }}">
            </div>
        </div>

        <h2 class="section-title">Lokasi</h2>
        <div class="field">
            <label for="alamat">Alamat Lengkap</label>
            <textarea id="alamat" name="alamat">{{ old('alamat', $umkm->alamat) }}</textarea>
        </div>
        <div class="grid-2">
            <div class="field">
                <label for="kelurahan">Kelurahan / Desa</label>
                <input id="kelurahan" type="text" name="kelurahan" value="{{ old('kelurahan', $umkm->kelurahan) }}">
            </div>
            <div class="field">
                <label for="kecamatan">Kecamatan</label>
                <input id="kecamatan" type="text" name="kecamatan" value="{{ old('kecamatan', $umkm->kecamatan) }}">
            </div>
        </div>
        <div class="field">
            <label for="kota">Kota / Kabupaten</label>
            <input id="kota" type="text" name="kota" value="{{ old('kota', $umkm->kota) }}">
        </div>

        <h2 class="section-title">Sosial Media</h2>
        <div class="grid-2">
            <div class="field">
                <label for="instagram">Instagram</label>
                <input id="instagram" type="text" name="instagram" value="{{ old('instagram', $umkm->instagram) }}" placeholder="@username">
            </div>
            <div class="field">
                <label for="facebook">Facebook</label>
                <input id="facebook" type="text" name="facebook" value="{{ old('facebook', $umkm->facebook) }}">
            </div>
            <div class="field">
                <label for="tiktok">TikTok</label>
                <input id="tiktok" type="text" name="tiktok" value="{{ old('tiktok', $umkm->tiktok) }}" placeholder="@username">
            </div>
            <div class="field">
                <label for="whatsapp">WhatsApp Bisnis</label>
                <input id="whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp) }}">
            </div>
        </div>
        <div class="field">
            <label for="website">Website / Link</label>
            <input id="website" type="url" name="website" value="{{ old('website', $umkm->website) }}" placeholder="https://">
        </div>

        <h2 class="section-title">QRIS & Foto</h2>
        <label class="check-row">
            <input type="checkbox" name="qris_aktif" value="1" @checked(old('qris_aktif', $umkm->qris_aktif))>
            <span>Sudah punya QRIS</span>
        </label>
        <div class="grid-2">
            <div class="field">
                <label for="qris_image">Upload QRIS</label>
                <input id="qris_image" type="file" name="qris_image" accept="image/*">
                @if ($umkm->qris_image)
                    <p class="hint">Sudah ada file QRIS tersimpan.</p>
                @endif
            </div>
            <div class="field">
                <label for="foto">Foto Usaha</label>
                <input id="foto" type="file" name="foto" accept="image/*">
                @if ($umkm->foto)
                    <p class="hint">Sudah ada foto tersimpan.</p>
                @endif
            </div>
        </div>

        <h2 class="section-title">Keterangan Pendataan *</h2>
        @php
            $status = old('status_pendataan', $umkm->status_pendataan ?: 'belum_diisi');
        @endphp
        <div class="status-group">
            <label class="status-option">
                <input type="radio" name="status_pendataan" value="bersedia" @checked($status === 'bersedia') required>
                <div>
                    <strong>Siap didata</strong>
                    <span>{{ \App\Models\Umkm::statusDescriptions()['bersedia'] }}</span>
                </div>
            </label>
            <label class="status-option">
                <input type="radio" name="status_pendataan" value="ragu" @checked($status === 'ragu')>
                <div>
                    <strong>Belum siap didata</strong>
                    <span>{{ \App\Models\Umkm::statusDescriptions()['ragu'] }}</span>
                </div>
            </label>
            <label class="status-option">
                <input type="radio" name="status_pendataan" value="belum_diisi" @checked($status === 'belum_diisi')>
                <div>
                    <strong>Belum diisi</strong>
                    <span>{{ \App\Models\Umkm::statusDescriptions()['belum_diisi'] }}</span>
                </div>
            </label>
        </div>

        <div class="field" style="margin-top:1rem">
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan">{{ old('catatan', $umkm->catatan) }}</textarea>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">
                {{ $isEdit ? 'Simpan perubahan' : 'Simpan data UMKM' }}
            </button>
            <a class="btn btn-ghost" href="{{ $isEdit ? route('umkm.detail', $umkm) : route('umkm.daftar') }}">Kembali</a>
        </div>
    </form>
@endsection
