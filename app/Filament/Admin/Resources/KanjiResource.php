<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KanjiResource\Pages;
use App\Filament\Admin\Resources\KanjiResource\RelationManagers;
use App\Models\Kanji;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;


class KanjiResource extends Resource
{
    protected static ?string $model = Kanji::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('character')
                    ->label('Huruf Kanji')
                    ->required() // Wajib diisi agar tidak error NOT NULL
                    ->maxLength(255),
                    
                TextInput::make('meaning')
                    ->label('Arti (Bahasa Indonesia)')
                    ->required()
                    ->maxLength(255),

                TextInput::make('kunyomi')
                    ->label('Cara Baca (Kunyomi)')
                    ->maxLength(255),

                TextInput::make('onyomi')
                    ->label('Cara Baca (Onyomi)')
                    ->maxLength(255),

                TextInput::make('category')
                    ->label('Kategori')
                    ->default('JLPT N5') // Nilai default biar cepat
                    ->maxLength(255),

                Textarea::make('example')
                    ->label('Contoh Kalimat')
                    ->columnSpanFull(), // Biar kotaknya lebar seukuran layar
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('character')->label('Kanji')->searchable(),
                Tables\Columns\TextColumn::make('meaning')->label('Arti')->searchable(),
                Tables\Columns\TextColumn::make('kunyomi')->label('Kunyomi')->searchable(),
                Tables\Columns\TextColumn::make('onyomi')->label('Onyomi')->searchable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori'),
                Tables\Columns\TextColumn::make('example')->label('Contoh'),
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal Dibuat'),
                Tables\Columns\TextColumn::make('updated_at')->label('Tanggal Diubah'),
            ])

            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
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
