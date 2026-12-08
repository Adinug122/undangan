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
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->string('groom_name');
            $table->string('groom_nickname')->nullable();
            $table->text('groom_parents')->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('bride_name');
            $table->string('bride_nickname')->nullable();
            $table->text('bride_parents')->nullable();
            $table->string('bride_photo')->nullable();
            $table->text('opening_text')->nullable();
            $table->text('quote_text')->nullable();
            $table->string('quote_source')->nullable();
            $table->text('closing_text')->nullable();
            $table->dateTime('akad_at')->nullable();
            $table->string('akad_venue')->nullable();
            $table->dateTime('reception_at')->nullable();
            $table->string('reception_venue')->nullable();
            $table->text('address')->nullable();
            $table->text('google_maps_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('music_path')->nullable();
            $table->json('gallery')->nullable();
            $table->string('accent_color', 7)->default('#8A6F5C');
            $table->json('gifts')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
