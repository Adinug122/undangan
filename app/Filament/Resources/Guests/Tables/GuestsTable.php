<?php

namespace App\Filament\Resources\Guests\Tables;

use App\Models\Guest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invitation.slug_undangan')
                    ->label('Undangan')
                    ->searchable(),
                TextColumn::make('nama_tamu')
                    ->label('Nama tamu')
                    ->searchable(),
                TextColumn::make('kode_tamu')
                    ->label('Kode undangan')
                    ->searchable(),
                TextColumn::make('nomor_telepon')
                    ->label('Nomor telepon')
                    ->searchable(),
                TextColumn::make('waktu_pertama_dibuka')
                    ->label('Pertama kali dibuka')
                    ->dateTime()
                    ->sortable(),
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
                Action::make('share_whatsapp')
                    ->label('Bagikan via WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->iconButton()
                    ->color('success')
                    ->url(fn (Guest $record): string => 'https://wa.me/?'.http_build_query([
                        'text' => sprintf(
                            'Halo %s, berikut link undangan personal untuk Anda: %s',
                            $record->nama_tamu,
                            route('invitation.public', [
                                'slug' => $record->invitation->slug_undangan,
                                'to' => $record->kode_tamu,
                            ]),
                        ),
                    ]))
                    ->openUrlInNewTab(),
            ])
                ->recordActionsColumnLabel('Aksi')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
