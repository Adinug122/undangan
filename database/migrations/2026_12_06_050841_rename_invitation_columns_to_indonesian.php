<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->renameColumn('slug', 'slug_undangan');
            $table->renameColumn('is_active', 'aktif');
            $table->renameColumn('groom_name', 'nama_pria');
            $table->renameColumn('groom_nickname', 'nama_panggilan_pria');
            $table->renameColumn('groom_parents', 'nama_orang_tua_pria');
            $table->renameColumn('groom_photo', 'foto_pria');
            $table->renameColumn('bride_name', 'nama_wanita');
            $table->renameColumn('bride_nickname', 'nama_panggilan_wanita');
            $table->renameColumn('bride_parents', 'nama_orang_tua_wanita');
            $table->renameColumn('bride_photo', 'foto_wanita');
            $table->renameColumn('opening_text', 'teks_pembuka');
            $table->renameColumn('quote_text', 'teks_kutipan');
            $table->renameColumn('quote_source', 'sumber_kutipan');
            $table->renameColumn('closing_text', 'teks_penutup');
            $table->renameColumn('akad_at', 'waktu_akad');
            $table->renameColumn('akad_venue', 'lokasi_akad');
            $table->renameColumn('reception_at', 'waktu_resepsi');
            $table->renameColumn('reception_venue', 'lokasi_resepsi');
            $table->renameColumn('address', 'alamat');
            $table->renameColumn('google_maps_url', 'tautan_peta');
            $table->renameColumn('cover_image', 'foto_sampul');
            $table->renameColumn('music_path', 'berkas_musik');
            $table->renameColumn('gallery', 'galeri');
            $table->renameColumn('accent_color', 'warna_aksen');
            $table->renameColumn('gifts', 'rekening_hadiah');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->renameColumn('invitation_id', 'undangan_id');
            $table->renameColumn('name', 'nama_tamu');
            $table->renameColumn('code', 'kode_tamu');
            $table->renameColumn('phone', 'nomor_telepon');
            $table->renameColumn('opened_at', 'waktu_pertama_dibuka');
        });

        Schema::table('wishes', function (Blueprint $table) {
            $table->renameColumn('invitation_id', 'undangan_id');
            $table->renameColumn('guest_id', 'tamu_id');
            $table->renameColumn('sender_name', 'nama_pengirim');
            $table->renameColumn('message', 'isi_ucapan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            $table->renameColumn('undangan_id', 'invitation_id');
            $table->renameColumn('tamu_id', 'guest_id');
            $table->renameColumn('nama_pengirim', 'sender_name');
            $table->renameColumn('isi_ucapan', 'message');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->renameColumn('undangan_id', 'invitation_id');
            $table->renameColumn('nama_tamu', 'name');
            $table->renameColumn('kode_tamu', 'code');
            $table->renameColumn('nomor_telepon', 'phone');
            $table->renameColumn('waktu_pertama_dibuka', 'opened_at');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->renameColumn('slug_undangan', 'slug');
            $table->renameColumn('aktif', 'is_active');
            $table->renameColumn('nama_pria', 'groom_name');
            $table->renameColumn('nama_panggilan_pria', 'groom_nickname');
            $table->renameColumn('nama_orang_tua_pria', 'groom_parents');
            $table->renameColumn('foto_pria', 'groom_photo');
            $table->renameColumn('nama_wanita', 'bride_name');
            $table->renameColumn('nama_panggilan_wanita', 'bride_nickname');
            $table->renameColumn('nama_orang_tua_wanita', 'bride_parents');
            $table->renameColumn('foto_wanita', 'bride_photo');
            $table->renameColumn('teks_pembuka', 'opening_text');
            $table->renameColumn('teks_kutipan', 'quote_text');
            $table->renameColumn('sumber_kutipan', 'quote_source');
            $table->renameColumn('teks_penutup', 'closing_text');
            $table->renameColumn('waktu_akad', 'akad_at');
            $table->renameColumn('lokasi_akad', 'akad_venue');
            $table->renameColumn('waktu_resepsi', 'reception_at');
            $table->renameColumn('lokasi_resepsi', 'reception_venue');
            $table->renameColumn('alamat', 'address');
            $table->renameColumn('tautan_peta', 'google_maps_url');
            $table->renameColumn('foto_sampul', 'cover_image');
            $table->renameColumn('berkas_musik', 'music_path');
            $table->renameColumn('galeri', 'gallery');
            $table->renameColumn('warna_aksen', 'accent_color');
            $table->renameColumn('rekening_hadiah', 'gifts');
        });
    }
};
