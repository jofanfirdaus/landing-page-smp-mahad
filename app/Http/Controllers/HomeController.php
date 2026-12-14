<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Employee;
use App\Models\Post;
use App\Models\SchoolSetting;
use App\Models\Slide;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'slides' => Slide::active()->get(),
            'school' => SchoolSetting::current(),
            'stats' => [
                'guru' => Employee::active()->where('category', 'guru')->count(),
                'karyawan' => Employee::active()->where('category', 'karyawan')->count(),
            ],
            'posts' => Post::published()->latest('published_at')->take(4)->get(),
            'albums' => Album::published()->take(5)->get(),
        ]);
    }
}