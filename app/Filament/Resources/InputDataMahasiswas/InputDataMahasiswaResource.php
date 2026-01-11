<?php

namespace App\Filament\Resources\InputDataMahasiswas;

use App\Filament\Resources\InputDataMahasiswas\Pages\CreateInputDataMahasiswa;
use App\Filament\Resources\InputDataMahasiswas\Pages\EditInputDataMahasiswa;
use App\Filament\Resources\InputDataMahasiswas\Pages\ListInputDataMahasiswas;
use App\Filament\Resources\InputDataMahasiswas\Schemas\InputDataMahasiswaForm;
use App\Filament\Resources\InputDataMahasiswas\Tables\InputDataMahasiswasTable;
use App\Models\InputDataMahasiswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InputDataMahasiswaResource extends Resource
{
    protected static ?string $model = InputDataMahasiswa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $navigationLabel = 'Data Mahasiswa';

    public static function form(Schema $schema): Schema
    {
        return InputDataMahasiswaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InputDataMahasiswasTable::configure($table);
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
            'index' => ListInputDataMahasiswas::route('/'),
            'create' => CreateInputDataMahasiswa::route('/create'),
            'edit' => EditInputDataMahasiswa::route('/{record}/edit'),
        ];
    }
}
