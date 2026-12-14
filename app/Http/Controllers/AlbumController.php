<?php

namespace App\Http\Controllers;

use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::published()->paginate(9);

        return view('galeri.index', compact('albums'));
    }

    public function show(Album $album)
    {
        abort_unless($album->is_published, 404);

        return view('galeri.show', compact('album'));
    }
}