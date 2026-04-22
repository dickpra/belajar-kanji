<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KanjiResource\Pages;
use App\Models\Kanji;
use App\Models\Program; // Import model Program
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select; // Import komponen Select

class KanjiResource extends Resource
{
    protected static ?string $model = Kanji::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open'; // Ikon buku agar sesuai dengan materi belajar

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('character')
                    ->label('Huruf Kanji')
                    ->required()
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

                // Kolom Kategori diubah menjadi Select Dinamis
                Select::make('category')
                    ->label('Bidang Pekerjaan (Kategori)')
                    ->options(Program::where('is_active', true)->pluck('name', 'name'))
                    ->required()
                    ->searchable(), // Bisa diketik untuk mencari

                Textarea::make('example')
                    ->label('Contoh Kalimat')
                    ->columnSpanFull(),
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
                
                // Tambahkan badge warna untuk kategori agar menarik
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable()
                    ->badge(), 

                Tables\Columns\TextColumn::make('example')
                    ->label('Contoh')
                    ->limit(30), // Dibatasi 30 huruf agar tabel tidak terlalu lebar

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(), // Tambahkan tombol hapus baris tunggal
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