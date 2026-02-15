<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book; // <--- Tambahkan baris ini!

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            [
                'category_id' => 1,
                'judul' => 'Laravel Dasar',
                'penulis' => 'Taylor',
                'tahun_terbit' => 2024,
                'stok' => 10
            ],
        ]);
    }
}