<?php

namespace App\Filament\Resources\Invitations\Tables;

use App\Models\Invitation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvitationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('slug_undangan')
                    ->label('Slug undangan')
                    ->searchable(),
                IconColumn::make('aktif')
                    ->label('Status aktif')
                    ->boolean(),
                SelectColumn::make('theme')
                    ->label('Tema undangan')
                    ->options(Invitation::THEME_OPTIONS),
                TextColumn::make('nama_pria')
                    ->label('Mempelai pria')
                    ->searchable(),
                TextColumn::make('nama_panggilan_pria')
                    ->label('Nama panggilan pria')
                    ->searchable(),
                ImageColumn::make('foto_pria')
                    ->label('Foto pria')
                    ->disk('public')
                    ->visibility('public')
                    ->imageSize(64),
                TextColumn::make('nama_wanita')
                    ->label('Mempelai wanita')
                    ->searchable(),
                TextColumn::make('nama_panggilan_wanita')
                    ->label('Nama panggilan wanita')
                    ->searchable(),
                ImageColumn::make('foto_wanita')
                    ->label('Foto wanita')
                    ->disk('public')
                    ->visibility('public')
                    ->imageSize(64),
                TextColumn::make('sumber_kutipan')
                    ->label('Sumber kutipan')
                    ->searchable(),
                TextColumn::make('waktu_akad')
                    ->label('Waktu akad')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('lokasi_akad')
                    ->label('Lokasi akad')
                    ->searchable(),
                TextColumn::make('waktu_resepsi')
                    ->label('Waktu resepsi')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('lokasi_resepsi')
                    ->label('Lokasi resepsi')
                    ->searchable(),
                ImageColumn::make('foto_sampul')
                    ->label('Foto sampul')
                    ->disk('public')
                    ->visibility('public')
                    ->imageSize(64),
                TextColumn::make('berkas_musik')
                    ->label('Berkas musik'),
                TextColumn::make('warna_aksen')
                    ->label('Warna aksen'),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
