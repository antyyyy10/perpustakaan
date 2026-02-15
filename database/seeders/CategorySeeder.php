<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // <--- PASTIKAN BARIS INI ADA!

class CategorySeeder extends Seeder
{
    public function run(): void
    {
    Category::updateOrCreate(
        ['nama_kategori' => 'Teknologi'],
        ['deskripsi' => 'Buku tentang pemrograman dan gadget']
        );
    Category::updateOrCreate(
        ['nama_kategori' => 'Sains'],
        ['deskripsi' => 'Buku tentang alam semesta dan penelitian']
        );
    }
}