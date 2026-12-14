<?php

namespace Database\Seeders;

use App\Models\SchoolPage;
use Illuminate\Database\Seeder;

class SchoolPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['title' => 'Visi dan Misi', 'slug' => 'visi-dan-misi', 'sort_order' => 1],
            ['title' => 'Struktur Organisasi', 'slug' => 'struktur-organisasi', 'sort_order' => 2],
        ];

        foreach ($pages as $page) {
            SchoolPage::updateOrCreate(
                ['slug' => $page['slug']],
                $page + ['content' => '<p>Isi halaman ini lewat panel admin.</p>', 'is_published' => true]
            );
        }
    }
}