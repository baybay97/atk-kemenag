<?php

namespace App\Filament\Resources\BarangAtks\Pages;

use App\Filament\Resources\BarangAtks\BarangAtkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBarangAtk extends EditRecord
{
    protected static string $resource = BarangAtkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
