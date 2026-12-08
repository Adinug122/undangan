<?php

namespace App\Filament\Resources\Guests\Schemas;

use App\Models\Guest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class GuestForm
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
                TextInput::make('nama_tamu')
                    ->label('Nama tamu')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, ?Guest $record): void {
                        $recordId = $record === null ? null : (int) $record->getKey();

                        $set('kode_tamu', Guest::generateUniqueCodeFromName($state ?? '', $recordId));
                    }),
                TextInput::make('kode_tamu')
                    ->label('Kode undangan (otomatis dari nama)')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->readOnly(),
                TextInput::make('nomor_telepon')
                    ->label('Nomor telepon')
                    ->tel(),
            ]);
    }
}
