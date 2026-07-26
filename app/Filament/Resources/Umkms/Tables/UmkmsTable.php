<?php

namespace App\Filament\Resources\Umkms\Tables;

use App\Models\Umkm;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UmkmsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(url('/images/umkm-placeholder.svg')),
                TextColumn::make('nama_usaha')
                    ->label('Nama Usaha')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Umkm $record): ?string => $record->nama_pemilik),
                TextColumn::make('jenis_usaha')
                    ->label('Jenis')
                    ->badge()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('kota')
                    ->label('Lokasi')
                    ->description(fn (Umkm $record): ?string => collect([$record->kecamatan, $record->kelurahan])->filter()->implode(', '))
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('no_hp')
                    ->label('Kontak')
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('qris_aktif')
                    ->label('QRIS')
                    ->boolean(),
                TextColumn::make('status_pendataan')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Umkm::statusOptions()[$state] ?? ($state ?? '-'))
                    ->color(fn (?string $state): string => match ($state) {
                        Umkm::STATUS_BERSEDIA => 'success',
                        Umkm::STATUS_RAGU => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status_pendataan')
                    ->label('Status Pendataan')
                    ->options(Umkm::statusOptions()),
                TernaryFilter::make('qris_aktif')
                    ->label('Punya QRIS'),
                TernaryFilter::make('is_completed')
                    ->label('Data lengkap'),
            ])
            ->recordActions([
                Action::make('lihatQr')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->color('gray')
                    ->modalHeading(fn (Umkm $record): string => 'QR Code — '.$record->nama_usaha)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (Umkm $record) => view('filament.umkm.qr-modal', [
                        'umkm' => $record,
                        'url' => $record->publicUrl(),
                        'qrSvg' => app(\App\Services\QrCodeService::class)->svg($record->publicUrl()),
                    ])),
                Action::make('ubahStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->form([
                        Select::make('status_pendataan')
                            ->label('Status Pendataan')
                            ->options(Umkm::statusOptions())
                            ->required(),
                    ])
                    ->fillForm(fn (Umkm $record): array => [
                        'status_pendataan' => $record->status_pendataan,
                    ])
                    ->action(function (Umkm $record, array $data): void {
                        $record->update([
                            'status_pendataan' => $data['status_pendataan'],
                        ]);

                        Notification::make()
                            ->title('Status berhasil diperbarui')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
