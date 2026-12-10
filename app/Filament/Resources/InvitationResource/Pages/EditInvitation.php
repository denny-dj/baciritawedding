<?php

namespace App\Filament\Resources\InvitationResource\Pages;

use App\Filament\Resources\InvitationResource;
use App\Models\Invitation;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvitation extends EditRecord
{
    protected static string $resource = InvitationResource::class;

    protected function getHeaderActions(): array
    {
        /** @var Invitation $record */
        $record = $this->getRecord();

        return [
            Actions\Action::make('bukaUndangan')
                ->label('Buka Undangan')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn () => $record->guestUrl())
                ->openUrlInNewTab(),

            Actions\Action::make('buatLinkTamu')
                ->label('Buat Link Tamu')
                ->icon('heroicon-o-link')
                ->modalHeading('Buat Link Tamu — ' . $record->couple_names)
                ->modalDescription('Tulis nama tamu, link personal & pesan WhatsApp akan dibuat otomatis.')
                ->modalIcon('heroicon-o-link')
                ->modalWidth('3xl')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Tutup')
                ->form(fn () => InvitationResource::guestLinkSchema($record)),

            Actions\DeleteAction::make(),
        ];
    }
}
