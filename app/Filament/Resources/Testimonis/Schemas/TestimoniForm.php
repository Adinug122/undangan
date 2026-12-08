<?php

namespace App\Filament\Resources\Testimonis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TestimoniForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('nama_pasangan')
            ->label('Nama Pasangan'),
            TextInput::make('testimoni')
            ->label('Testimoni')
            ]);
    }
}
