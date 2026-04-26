<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KanjiResource\Pages;
use App\Filament\Admin\Resources\KanjiResource\RelationManagers;
use App\Models\Kanji;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KanjiResource extends Resource
{
    protected static ?string $model = Kanji::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Utama')
                ->description('Data dasar huruf Kanji')
                ->schema([
                    Forms\Components\TextInput::make('character')->required()->label('Huruf Kanji'),
                    Forms\Components\Select::make('category')
                        ->label('Program LPK')
                        ->options(Program::where('is_active', true)->pluck('name', 'name'))
                        ->required(),
                    Forms\Components\TextInput::make('indonesian_meaning')->label('Arti Indonesia'),
                    Forms\Components\TextInput::make('english_meaning')->label('Arti Inggris'),
                ])->columns(2),

            Forms\Components\Section::make('Cara Baca & Contoh')
                ->schema([
                    Forms\Components\TextInput::make('onyomi')->label('Onyomi (Katakana)'),
                    Forms\Components\TextInput::make('kunyomi')->label('Kunyomi (Hiragana)'),
                    Forms\Components\Textarea::make('japanese_example')->label('Penggunaan Dasar')->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('character')->label('Kanji')->searchable(),
            Tables\Columns\TextColumn::make('indonesian_meaning')->label('Arti Indonesia'),
            Tables\Columns\TextColumn::make('english_meaning')->label('Arti Inggris'),
            Tables\Columns\TextColumn::make('onyomi')->label('Onyomi'),
            Tables\Columns\TextColumn::make('kunyomi')->label('Kunyomi'),
            Tables\Columns\TextColumn::make('category')->badge(),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            // Daftarkan Relation Manager di sini
            RelationManagers\VocabulariesRelationManager::class,
            RelationManagers\SentencesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKanjis::route('/'),
            'create' => Pages\CreateKanji::route('/create'),
            'edit' => Pages\EditKanji::route('/{record}/edit'),
        ];
    }
}