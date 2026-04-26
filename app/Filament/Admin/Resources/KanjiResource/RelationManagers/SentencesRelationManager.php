<?php

namespace App\Filament\Admin\Resources\KanjiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SentencesRelationManager extends RelationManager
{
    // Nama relasi yang diambil dari model Kanji
    protected static string $relationship = 'sentences';

    // Ubah judul yang tampil di halaman admin
    protected static ?string $title = 'Contoh Kalimat';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('sentence_jp')
                    ->label('Kalimat (Bahasa Jepang)')
                    ->required()
                    ->columnSpanFull() // Membuat kotak isian menjadi lebar penuh
                    ->rows(3), // Tinggi kotak isian
                    
                Forms\Components\Textarea::make('sentence_en')
                    ->label('Arti (Bahasa Indonesia)')
                    ->columnSpanFull()
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sentence_jp')
            ->columns([
                Tables\Columns\TextColumn::make('sentence_jp')
                    ->label('Kalimat Jepang')
                    ->searchable()
                    ->wrap(), // Membungkus teks agar turun ke bawah jika terlalu panjang

                Tables\Columns\TextColumn::make('sentence_en')
                    ->label('Arti Indonesia')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Kalimat'), // Ubah teks tombol tambah
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}