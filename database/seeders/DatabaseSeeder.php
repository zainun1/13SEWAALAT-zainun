<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// ✅ panggil class yang benar
use Database\Seeders\sewaalatzainun;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(sewaalatzainun::class);
    }
}