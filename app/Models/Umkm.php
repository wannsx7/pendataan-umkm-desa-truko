<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Umkm extends Model
{
    use HasFactory;

    public const STATUS_BELUM_DIISI = 'belum_diisi';

    public const STATUS_BERSEDIA = 'bersedia';

    public const STATUS_RAGU = 'ragu';

    protected $fillable = [
        'uuid',
        'nama_usaha',
        'nama_pemilik',
        'no_hp',
        'email',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'jenis_usaha',
        'produk_utama',
        'instagram',
        'facebook',
        'tiktok',
        'whatsapp',
        'website',
        'qris_aktif',
        'qris_image',
        'foto',
        'status_pendataan',
        'catatan',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'qris_aktif' => 'boolean',
            'is_completed' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Umkm $umkm): void {
            if (empty($umkm->uuid)) {
                $umkm->uuid = (string) Str::uuid();
            }
        });
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_BELUM_DIISI => 'Belum diisi',
            self::STATUS_BERSEDIA => 'Siap didata',
            self::STATUS_RAGU => 'Belum siap didata',
        ];
    }

    public static function statusDescriptions(): array
    {
        return [
            self::STATUS_BELUM_DIISI => 'Belum ada keputusan dari pemilik usaha.',
            self::STATUS_BERSEDIA => 'Pemilik setuju datanya dicatat dan dikelola.',
            self::STATUS_RAGU => 'Pemilik belum siap; bisa diubah nanti jika sudah setuju.',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status_pendataan] ?? $this->status_pendataan;
    }

    public function publicUrl(): string
    {
        return route('umkm.detail', $this->uuid);
    }

    public function lokasiSingkat(): string
    {
        return collect([$this->kelurahan, $this->kecamatan, $this->kota])
            ->filter()
            ->implode(', ');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
