<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::statement("INSERT INTO categories (name, description, created_at, updated_at) VALUES
            ('Elektronik', 'Produk elektronik dan gadget', NOW(), NOW()),
            ('Pakaian', 'Pakaian pria dan wanita', NOW(), NOW()),
            ('Makanan', 'Makanan dan minuman segar', NOW(), NOW()),
            ('Buku', 'Buku pelajaran dan novel', NOW(), NOW())
        ");
    }
}