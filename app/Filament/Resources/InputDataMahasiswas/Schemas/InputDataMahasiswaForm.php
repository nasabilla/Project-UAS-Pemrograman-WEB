<?php

namespace App\Filament\Resources\InputDataMahasiswas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;

class InputDataMahasiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('Nama')
                    ->required(),
                TextInput::make('NPM')
                    ->label('NPM')
                    ->required(),
                TextInput::make('Nomor_Telepon')
                    ->label('Nomor Telepon')
                    ->required(),
                Select::make('Program_Studi')
                    ->label('Program Studi')
                    ->options([
                        'Pendidikan Teknologi Informasi' => 'Pendidikan Teknologi Informasi',
                    ]),
                Select::make('Jam_Kuliah')
                    ->label('Jam Kuliah')
                    ->options([
                        'Senin, 10:40 - 13:10' => 'Senin, 10:40 - 13:10',
                        'Senin, 08:00 - 10:30' => 'Senin, 08:00 - 10:30',
                        'Selasa, 08:00 - 10:30' => 'Selasa, 08:00 - 10:30',
                        'Selasa, 15:40 - 17:20' => 'Selasa, 15:40 - 17:20',
                        'Selasa, 13:00 - 15:30' => 'Selasa, 13:00 - 15:30',
                        'Rabu, 08:00 - 09:40' => 'Rabu, 08:00 - 09:40',
                        'Rabu, 09:50 - 11:30' => 'Rabu, 09:50 - 11:30',
                        'Kamis, 08:00 - 09:40' => 'Kamis, 08:00 - 09:40',
                        'Jumat, 08:00 - 09:40' => 'Jumat, 08:00 - 09:40',
                    ]),
                Textarea::make('Saran/Komentar')
                    ->label('Saran/Komentar')
                    ->default(null),
                Radio::make('Mata_Kuliah')
                    ->label('Mata Kuliah')
                    ->options([
                        'Kewirausahaan Teknologi Informasi' => 'Kewirausahaan Teknologi Informasi',
                        'Internet of Things' => 'Internet of Things',
                        'Sistem Informasi Geografis' => 'Sistem Informasi Geografis',
                        'Manajemen dan Teknologi PJJ' => 'Manajemen dan Teknologi PJJ',
                        'Pemrograman Web' => 'Pemrograman Web',
                        'Rekayasa Perangkat Lunak' => 'Rekayasa Perangkat Lunak',
                        'Manajemen Pendidikan' => 'Manajemen Pendidikan',
                        'Pendidikan Inklusif' => 'Pendidikan Inklusif',
                        'Multimedia (Pilihan)' => 'Multimedia (Pilihan)',
                    ]),
            ]);
    }
}
