<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UploadController extends Controller
{

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:51200',
            'type' => 'required|in:user,artist,album,track,playlist,audio',
        ]);

        if ($request->type === 'audio') {
            $request->validate(['file' => 'mimes:mp3,m4a,flac,wav,ogg']);
        } else {
            $request->validate(['file' => 'image']);
        }

        $path = $request->file('file')->store($request->type, 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

}
