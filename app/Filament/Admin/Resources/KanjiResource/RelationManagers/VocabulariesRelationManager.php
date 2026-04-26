<?php

namespace App\Filament\Admin\Resources\KanjiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VocabulariesRelationManager extends RelationManager
{
    protected static string $relationship = 'vocabularies';
    protected static ?string $title = 'Kosakata (Jukugo)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('word')
                    ->label('Kosakata (Kanji)')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('reading')
                    ->label('Cara Baca (Hiragana)')
                    ->maxLength(255),

                Forms\Components\TextInput::make('meaning')
                    ->label('Arti Indonesia')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('word')
            ->columns([
                Tables\Columns\TextColumn::make('word')
                    ->label('Kosakata')
                    ->searchable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('reading')
                    ->label('Cara Baca')
                    ->searchable(),

                Tables\Columns\TextColumn::make('meaning')
                    ->label('Arti')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Kosakata'),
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