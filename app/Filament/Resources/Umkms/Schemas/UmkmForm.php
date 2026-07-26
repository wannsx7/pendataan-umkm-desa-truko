<?php

namespace App\Filament\Resources\Umkms\Schemas;

use App\Models\Umkm;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UmkmForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Usaha')
                    ->schema([
                        TextInput::make('nama_usaha')
                            ->label('Nama Usaha')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('nama_pemilik')
                            ->label('Nama Pemilik')
                            ->maxLength(255),
                        TextInput::make('jenis_usaha')
                            ->label('Jenis Usaha')
                            ->placeholder('Contoh: Kuliner, Fashion, Kerajinan')
                            ->maxLength(255),
                        TextInput::make('produk_utama')
                            ->label('Produk Utama')
                            ->maxLength(255),
                        TextInput::make('no_hp')
                            ->label('No. HP / WhatsApp')
                            ->tel()
                            ->maxLength(30),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Lokasi')
                    ->schema([
                        Textarea::make('alamat')
                            ->label('Alamat Lengkap')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('kelurahan')
                            ->label('Kelurahan / Desa')
                            ->maxLength(255),
                        TextInput::make('kecamatan')
                            ->label('Kecamatan')
                            ->maxLength(255),
                        TextInput::make('kota')
                            ->label('Kota / Kabupaten')
                            ->maxLength(255),
                    ])
                    ->columns(3),

                Section::make('Sosial Media')
                    ->schema([
                        TextInput::make('instagram')
                            ->label('Instagram')
                            ->prefix('@')
                            ->maxLength(255),
                        TextInput::make('facebook')
                            ->label('Facebook')
                            ->maxLength(255),
                        TextInput::make('tiktok')
                            ->label('TikTok')
                            ->prefix('@')
                            ->maxLength(255),
                        TextInput::make('whatsapp')
                            ->label('WhatsApp Bisnis')
                            ->tel()
                            ->maxLength(30),
                        TextInput::make('website')
                            ->label('Website / Link')
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('QRIS & Foto')
                    ->schema([
                        Toggle::make('qris_aktif')
                            ->label('Sudah punya QRIS')
                            ->inline(false),
                        FileUpload::make('qris_image')
                            ->label('Foto / Gambar QRIS')
                            ->image()
                            ->directory('qris')
                            ->disk('public')
                            ->visibility('public'),
                        FileUpload::make('foto')
                            ->label('Foto Usaha')
                            ->image()
                            ->directory('umkm')
                            ->disk('public')
                            ->visibility('public'),
                    ])
                    ->columns(3),

                Section::make('Status Pendataan')
                    ->schema([
                        ToggleButtons::make('status_pendataan')
                            ->label('Keterangan')
                            ->options(Umkm::statusOptions())
                            ->colors([
                                Umkm::STATUS_BELUM_DIISI => 'gray',
                                Umkm::STATUS_BERSEDIA => 'success',
                                Umkm::STATUS_RAGU => 'warning',
                            ])
                            ->inline()
                            ->required()
                            ->default(Umkm::STATUS_BELUM_DIISI)
                            ->columnSpanFull(),
                        Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_completed')
                            ->label('Data sudah lengkap')
                            ->inline(false),
                    ])
                    ->columns(2),
            ]);
    }
}
