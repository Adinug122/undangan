<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_produk')
                    ->label('Nama produk')
                    ->required()
                    ->maxLength(255),
                TextInput::make('harga')
                    ->label('Harga')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->required(),
                FileUpload::make('img')
                    ->label('Gambar produk')
                    ->image()
                    ->imagePreviewHeight('240')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('produk')
                    ->required(),
            ]);
    }
}
