<?php

namespace App\Filament\Resources\Invitations\Schemas;

use App\Models\Invitation;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug_undangan')
                    ->label('Slug undangan')
                    ->required()
                    ->unique(ignoreRecord: true),
                Toggle::make('aktif')
                    ->label('Undangan aktif')
                    ->default(true)
                    ->required(),
                Select::make('theme')
                    ->label('Tema undangan')
                    ->options(Invitation::THEME_OPTIONS)
                    ->default('classic')
                    ->required(),
                TextInput::make('nama_pria')
                    ->label('Nama lengkap mempelai pria')
                    ->required(),
                TextInput::make('nama_panggilan_pria')
                    ->label('Nama panggilan mempelai pria'),
                Textarea::make('nama_orang_tua_pria')
                    ->label('Nama orang tua mempelai pria')
                    ->columnSpanFull(),
                FileUpload::make('foto_pria')
                    ->label('Foto mempelai pria')
                    ->image()
                    ->imagePreviewHeight('240')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('undangan/mempelai'),
                TextInput::make('nama_wanita')
                    ->label('Nama lengkap mempelai wanita')
                    ->required(),
                TextInput::make('nama_panggilan_wanita')
                    ->label('Nama panggilan mempelai wanita'),
                Textarea::make('nama_orang_tua_wanita')
                    ->label('Nama orang tua mempelai wanita')
                    ->columnSpanFull(),
                FileUpload::make('foto_wanita')
                    ->label('Foto mempelai wanita')
                    ->image()
                    ->imagePreviewHeight('240')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('undangan/mempelai'),
                Textarea::make('teks_pembuka')
                    ->label('Teks pembuka')
                    ->columnSpanFull(),
                Textarea::make('teks_kutipan')
                    ->label('Kutipan atau ayat')
                    ->columnSpanFull(),
                TextInput::make('sumber_kutipan')
                    ->label('Sumber kutipan'),
                Textarea::make('teks_penutup')
                    ->label('Teks penutup')
                    ->columnSpanFull(),
                DateTimePicker::make('waktu_akad')
                    ->label('Tanggal dan waktu akad'),
                TextInput::make('lokasi_akad')
                    ->label('Lokasi akad'),
                DateTimePicker::make('waktu_resepsi')
                    ->label('Tanggal dan waktu resepsi'),
                TextInput::make('lokasi_resepsi')
                    ->label('Lokasi resepsi'),
                Textarea::make('alamat')
                    ->label('Alamat lengkap')
                    ->columnSpanFull(),
                TextInput::make('tautan_peta')
                    ->label('Tautan Google Maps')
                    ->url()
                    ->columnSpanFull(),
                FileUpload::make('foto_sampul')
                    ->label('Foto sampul')
                    ->image()
                    ->imagePreviewHeight('240')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('undangan/sampul'),
                FileUpload::make('berkas_musik')
                    ->label('Musik Latar')
                    ->acceptedFileTypes([
                        'audio/mpeg',
                        'audio/ogg',
                        'audio/wav',
                        'audio/x-wav',
                    ])
                    ->disk('public')
                    ->visibility('public')
                    ->directory('audio/music'),
                FileUpload::make('galeri')
                    ->label('Foto galeri')
                    ->multiple()
                    ->image()
                    ->imagePreviewHeight('160')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('undangan/galeri')
                    ->columnSpanFull(),
                ColorPicker::make('warna_aksen')
                    ->label('Warna aksen')
                    ->required()
                    ->default('#8A6F5C'),
                Repeater::make('rekening_hadiah')
                    ->label('Rekening hadiah')
                    ->schema([
                        TextInput::make('bank')
                            ->label('Nama bank')
                            ->placeholder('Contoh: BCA, BNI, Mandiri')
                            ->helperText('Logo bank otomatis muncul untuk bank umum (BCA, BNI, BRI, Mandiri, BSI, dan lainnya).')
                            ->required(),
                        FileUpload::make('logo')
                            ->label('Logo bank')
                            ->helperText('Opsional. Unggah logo bila ingin tampilan khusus.')
                            ->image()
                            ->imagePreviewHeight('80')
                            ->disk('public')
                            ->visibility('public')
                            ->directory('undangan/bank'),
                        TextInput::make('number')
                            ->label('Nomor rekening')
                            ->required(),
                        TextInput::make('name')
                            ->label('Nama pemilik rekening')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
