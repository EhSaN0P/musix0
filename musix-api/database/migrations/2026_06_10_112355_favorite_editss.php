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
        if (Schema::hasTable('favorite_tracks')) {
            return;
        }

        Schema::create('favorite_tracks', function (Blueprint $table) {

            $table->foreignId('track_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('album_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('playlist_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('artist_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
        });


    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_tracks');
    }
};
