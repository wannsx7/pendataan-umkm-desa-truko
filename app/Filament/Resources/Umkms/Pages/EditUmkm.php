<?php

namespace App\Filament\Resources\Umkms\Pages;

use App\Filament\Resources\Umkms\UmkmResource;
use App\Models\Umkm;
use App\Services\QrCodeService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUmkm extends EditRecord
{
    protected static string $resource = UmkmResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatQr')
                ->label('QR Code')
                ->icon('heroicon-o-qr-code')
                ->color('gray')
                ->modalHeading(fn (): string => 'QR Code — '.$this->getRecord()->nama_usaha)
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Tutup')
                ->modalContent(function () {
                    /** @var Umkm $umkm */
                    $umkm = $this->getRecord();

                    return view('filament.umkm.qr-modal', [
                        'umkm' => $umkm,
                        'url' => $umkm->publicUrl(),
                        'qrSvg' => app(QrCodeService::class)->svg($umkm->publicUrl()),
                    ]);
                }),
            DeleteAction::make(),
        ];
    }
}
