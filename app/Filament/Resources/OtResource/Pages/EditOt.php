<?php

namespace App\Filament\Resources\OtResource\Pages;

use App\Filament\Resources\OtResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOt extends EditRecord
{
    protected static string $resource = OtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return OtResource::getUrl('index');
    }
}
