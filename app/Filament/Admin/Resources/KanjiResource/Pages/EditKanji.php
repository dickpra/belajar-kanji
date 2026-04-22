<?php

namespace App\Filament\Admin\Resources\KanjiResource\Pages;

use App\Filament\Admin\Resources\KanjiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKanji extends EditRecord
{
    protected static string $resource = KanjiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
