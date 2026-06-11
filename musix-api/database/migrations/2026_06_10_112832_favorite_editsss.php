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
        if (! Schema::hasTable('favorite_tracks')) {
            Schema::create('favorite_tracks', function (Blueprint $table) {

                $table->id();

                $table->foreignId('track_id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
                $table->enum('type', ['remix', 'original'])->default('original');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('favorite_playlists')) {
            Schema::create('favorite_playlists', function (Blueprint $table) {

                $table->id();

                $table->foreignId('playlist_id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('favorite_albums')) {
            Schema::create('favorite_albums', function (Blueprint $table) {

                $table->id();

                $table->foreignId('album_id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('favorite_artists')) {
            Schema::create('favorite_artists', function (Blueprint $table) {

                $table->id();

                $table->foreignId('artist_id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
                $table->timestamps();
            });
        }





    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_artists');
        Schema::dropIfExists('favorite_albums');
        Schema::dropIfExists('favorite_playlists');
        Schema::dropIfExists('favorite_tracks');
    }
};
