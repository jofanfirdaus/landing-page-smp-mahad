<?php

namespace App\Http\Controllers;

use App\Models\PpdbBrochure;

class PpdbController extends Controller
{
    public function index()
    {
        return view('ppdb.index', [
            'brochures' => PpdbBrochure::published()->get(),
        ]);
    }
}