<?php

namespace App\Http\Controllers;

use App\Models\SchoolPage;

class SchoolPageController extends Controller
{
    public function show(SchoolPage $schoolPage)
    {
        abort_unless($schoolPage->is_published, 404);

        return view('profil.show', ['page' => $schoolPage]);
    }
}