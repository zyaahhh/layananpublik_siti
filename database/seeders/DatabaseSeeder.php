<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Masyarakat;
use App\Models\Layanan;
use App\Models\Pertanyaan;
use App\Models\Faq;
use App\Models\ProfilPerusahaan;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        $this->call(MasyarakatSeeder::class);
        $this->call(LayananSeeder::class);
        $this->call(PertanyaanSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(ProfilPerusahaanSeeder::class);
    }
}
