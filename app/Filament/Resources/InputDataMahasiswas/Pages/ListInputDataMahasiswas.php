<?php

namespace App\Filament\Resources\InputDataMahasiswas\Pages;

use App\Filament\Resources\InputDataMahasiswas\InputDataMahasiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInputDataMahasiswas extends ListRecords
{
    protected static string $resource = InputDataMahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Tambah Data Mahasiswa'),
        ];
    }

    public function getTitle(): string
    {
        return 'Data Mahasiswa';
    }

}
