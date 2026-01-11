<?php

namespace App\Filament\Resources\InputDataMahasiswas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InputDataMahasiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('Nama')
                    ->searchable(),
                TextColumn::make('NPM')
                    ->label('NPM')
                    ->searchable(),
                TextColumn::make('Nomor_Telepon')
                    ->label('Nomor Telepon')
                    ->searchable(),
                TextColumn::make('Program_Studi')
                    ->label('Program Studi')
                    ->searchable(),
                TextColumn::make('Mata_Kuliah')
                    ->label('Mata Kuliah')
                    ->searchable(),
                TextColumn::make('Jam_Kuliah')
                    ->label('Jam Kuliah')
                    ->searchable(),
                TextColumn::make('Saran/Komentar')
                    ->label('Saran/Komentar')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(), 
                    EditAction::make(), 
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
