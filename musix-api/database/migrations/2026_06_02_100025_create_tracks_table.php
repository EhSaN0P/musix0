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
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('artist_id');
            $table->unsignedBigInteger('album_id')->nullable();
            $table->string('title');
            $table->enum('type', ['original', 'remix']);
            $table->string('cover_image')->nullable();
            $table->text('lyrics')->nullable();
            $table->integer('play_count')->default(0);
            $table->timestamps();

            $table->foreign('artist_id')->references('id')->on('artists')->onDelete('cascade');
            $table->foreign('album_id')->references('id')->on('albums')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('genre_track');
        Schema::dropIfExists('track_plays');
        Schema::dropIfExists('favorite_tracks');
        Schema::dropIfExists('playlist_track');
        Schema::dropIfExists('tracks');
    }
};
