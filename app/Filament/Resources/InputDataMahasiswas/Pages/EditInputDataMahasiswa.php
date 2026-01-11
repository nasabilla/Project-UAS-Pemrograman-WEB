<?php

namespace App\Filament\Resources\InputDataMahasiswas\Pages;

use App\Filament\Resources\InputDataMahasiswas\InputDataMahasiswaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInputDataMahasiswa extends EditRecord
{
    protected static string $resource = InputDataMahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getTitle(): string
    {
        return 'Edit Data Mahasiswa';
    }
}
