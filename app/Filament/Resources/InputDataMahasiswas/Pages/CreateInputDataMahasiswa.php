<?php

namespace App\Filament\Resources\InputDataMahasiswas\Pages;

use App\Filament\Resources\InputDataMahasiswas\InputDataMahasiswaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInputDataMahasiswa extends CreateRecord
{
    protected static string $resource = InputDataMahasiswaResource::class;

    public function getTitle(): string
    {
        return 'INPUT DATA MAHASISWA';
    }
}

