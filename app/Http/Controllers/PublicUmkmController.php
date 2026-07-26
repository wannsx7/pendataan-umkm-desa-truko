<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicUmkmController extends Controller
{
    public function home(QrCodeService $qrCode): View
    {
        $daftarUrl = route('umkm.daftar');

        return view('pendataan.home', [
            'daftarUrl' => $daftarUrl,
            'qrSvg' => $qrCode->svg($daftarUrl, 10),
        ]);
    }

    public function daftar(Request $request): View
    {
        $query = Umkm::query()->latest('updated_at');

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('jenis_usaha', 'like', "%{$search}%")
                    ->orWhere('kota', 'like', "%{$search}%")
                    ->orWhere('kecamatan', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status_pendataan', $status);
        }

        return view('pendataan.daftar', [
            'umkms' => $query->paginate(12)->withQueryString(),
            'search' => $search ?? '',
            'status' => $status ?? '',
            'total' => Umkm::query()->count(),
        ]);
    }

    public function detail(Umkm $umkm): View
    {
        return view('pendataan.detail', [
            'umkm' => $umkm,
        ]);
    }

    public function create(): View
    {
        return view('pendataan.form', [
            'umkm' => new Umkm([
                'status_pendataan' => Umkm::STATUS_BELUM_DIISI,
                'qris_aktif' => false,
            ]),
            'isEdit' => false,
        ]);
    }

    public function edit(Umkm $umkm): View
    {
        return view('pendataan.form', [
            'umkm' => $umkm,
            'isEdit' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_completed'] = true;

        $umkm = Umkm::query()->create($data);

        return redirect()
            ->route('pendataan.success', $umkm)
            ->with('success', 'Data UMKM berhasil disimpan.');
    }

    public function update(Request $request, Umkm $umkm): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_completed'] = true;

        $umkm->update($data);

        return redirect()
            ->route('umkm.detail', $umkm)
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function success(Umkm $umkm, QrCodeService $qrCode): View
    {
        return view('pendataan.success', [
            'umkm' => $umkm,
            'url' => $umkm->publicUrl(),
            'qrSvg' => $qrCode->svg($umkm->publicUrl(), 7),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'kelurahan' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:255'],
            'jenis_usaha' => ['nullable', 'string', 'max:255'],
            'produk_utama' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'tiktok' => ['nullable', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'qris_aktif' => ['nullable', 'boolean'],
            'status_pendataan' => ['required', 'in:belum_diisi,bersedia,ragu'],
            'catatan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:4096'],
            'qris_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['qris_aktif'] = $request->boolean('qris_aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('umkm', 'public');
        } else {
            unset($data['foto']);
        }

        if ($request->hasFile('qris_image')) {
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        } else {
            unset($data['qris_image']);
        }

        return $data;
    }
}
