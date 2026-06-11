<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->enum('type', ['artist', 'remixer']);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_artists');
        Schema::dropIfExists('genre_track');
        Schema::dropIfExists('track_plays');
        Schema::dropIfExists('favorite_tracks');
        Schema::dropIfExists('playlist_track');
        Schema::dropIfExists('favorite_playlists');
        Schema::dropIfExists('playlists');
        Schema::dropIfExists('tracks');
        Schema::dropIfExists('favorite_albums');
        Schema::dropIfExists('albums');
        Schema::dropIfExists('artists');
    }
};
