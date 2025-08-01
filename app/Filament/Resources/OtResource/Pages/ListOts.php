<?php

namespace App\Filament\Resources\OtResource\Pages;

use App\Filament\Resources\OtResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOts extends ListRecords
{
    protected static string $resource = OtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
