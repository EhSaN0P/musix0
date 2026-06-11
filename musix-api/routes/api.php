<?php

use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\RemixerController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\TrackController;
use App\Http\Controllers\Api\TrackPlayController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware('auth:sanctum')->get('/auth/me', [AuthController::class, 'me']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Logout فقط برای کاربران لاگین کرده
Route::middleware('auth:sanctum')->post('/auth/logout', [AuthController::class, 'logout']);


Route::apiResource('tracks', TrackController::class);
Route::apiResource('artists', ArtistController::class);
Route::apiResource('albums', AlbumController::class);
Route::apiResource('remixers', RemixerController::class);
Route::apiResource('users', UserController::class);
Route::apiResource('genres', GenreController::class);
Route::apiResource('playlists', PlaylistController::class);




Route::middleware('auth:sanctum')->group(function () {
Route::get('/playlists', [PlaylistController::class, 'index']);
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show']);
    Route::post('/playlists', [PlaylistController::class, 'store']);
    Route::put('/playlists/{playlist}', [PlaylistController::class, 'update']);
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy']);
    Route::post('/playlists/{playlist}/tracks', [PlaylistController::class, 'addTracks']);
    Route::delete('/playlists/{playlist}/tracks/{track}', [PlaylistController::class, 'removeTrack']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/favorites/tracks/{track}/check', [FavoriteController::class, 'checkTrack']);
    Route::get('/favorites/remixes/{track}/check', [FavoriteController::class, 'checkRemix']);
    Route::get('/favorites/artists/{artist}/check', [FavoriteController::class, 'checkArtist']);
    Route::get('/favorites/albums/{album}/check', [FavoriteController::class, 'checkAlbum']);
    Route::get('/favorites/remixers/{remixer}/check', [FavoriteController::class, 'checkRemixer']);
    Route::get('/favorites/albums/{album}/check', [FavoriteController::class, 'checkAlbum']);
    Route::get('/favorites/playlists/{playlist}/check', [FavoriteController::class, 'checkPlaylist']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/favorites/tracks/{track}', [FavoriteController::class, 'toggleTrack']);
    Route::post('/favorites/remixes/{track}', [FavoriteController::class, 'toggleRemix']);
    Route::post('/favorites/remixers/{remixer}', [FavoriteController::class, 'toggleRemixer']);
    Route::post('/favorites/artists/{artist}', [FavoriteController::class, 'toggleArtist']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/albums/{album}', [FavoriteController::class, 'toggleAlbum']);
    Route::post('/favorites/playlists/{playlist}', [FavoriteController::class, 'togglePlaylist']);
});



Route::middleware('auth:sanctum')->group(function () {

    Route::post(
        '/tracks/{track}/play',
        [TrackPlayController::class, 'store']
    );

    Route::get(
        '/recently-played',
        [TrackPlayController::class, 'recent']
    );

});



Route::get(
    '/search',
    [SearchController::class, 'index']
);




Route::get('/', [HomeController::class, 'index']);

Route::middleware('auth:sanctum')->post(
    '/upload',
    [UploadController::class, 'upload']
);



Route::middleware('auth:sanctum')->group(function () {

    Route::put('/profile', [UserController::class, 'updateProfile']);

    Route::put('/profile/password', [UserController::class, 'changePassword']);

});

