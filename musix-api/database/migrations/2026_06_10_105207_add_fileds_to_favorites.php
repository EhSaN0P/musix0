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
        Schema::table('favorite_tracks', function (Blueprint $table) {


            $table->foreignId('album_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('playlist_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('artist_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
        }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorite_tracks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('album_id');
            $table->dropConstrainedForeignId('playlist_id');
            $table->dropConstrainedForeignId('artist_id');
        });
    }
};
