<?php

namespace App\Filament\Resources\Wishes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WishForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('undangan_id')
                    ->label('Undangan')
                    ->relationship('invitation', 'slug_undangan')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('tamu_id')
                    ->label('Tamu terkait')
                    ->relationship('guest', 'nama_tamu')
                    ->searchable()
                    ->preload(),
                TextInput::make('nama_pengirim')
                    ->label('Nama pengirim')
                    ->required(),
                Textarea::make('isi_ucapan')
                    ->label('Isi ucapan dan doa')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
