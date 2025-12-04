<?php

namespace App\Filament\Resources\BarangAtks\Pages;

use App\Filament\Resources\BarangAtks\BarangAtkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBarangAtks extends ListRecords
{
    protected static string $resource = BarangAtkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
