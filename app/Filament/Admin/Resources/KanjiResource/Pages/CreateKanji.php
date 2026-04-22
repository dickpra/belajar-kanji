<?php

namespace App\Filament\Admin\Resources\KanjiResource\Pages;

use App\Filament\Admin\Resources\KanjiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKanji extends CreateRecord
{
    protected static string $resource = KanjiResource::class;
}
