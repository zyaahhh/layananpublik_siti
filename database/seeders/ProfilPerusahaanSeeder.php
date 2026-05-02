<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProfilPerusahaan;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run()
    {
        ProfilPerusahaan::create([
        'nama_instansi' => 'Pusat Sumber Daya Mineral BatuBara dan Panas Bumi (PSDMBP)',
        'alamat' => 'Jl. Soekarno-Hatta No. 444, Pasirlaya, Kec. Regol, Kota Bandung, Jawa Barat 40254',
        'deskripsi' => 'Pusat Sumber Daya Mineral, Batubara dan Panas Bumi (PSDMBP) merupakan unit kerja di bawah Badan Geologi, Kementerian Energi dan Sumber Daya Mineral Republik Indonesia yang memiliki tugas melaksanakan perumusan kebijakan teknis, pembinaan, serta pengelolaan dan penyediaan data serta informasi di bidang sumber daya mineral, batubara, dan panas bumi secara profesional dan terintegrasi.',
        'visi' => 'Menjadi institusi yang handal dalam pengungkapan potensi sumber daya geologi untuk peningkatan investasi sektor Energi Sumber Daya dan Mineral (ESDM) guna menunjang percepatan pembangunan nasional.',
      'misi' => "Meningkatkan pengungkapan dan pemanfaatan wilayah keprospekan serta status potensi sumber daya mineral, panas bumi dan energi fosil untuk percepatan investasi pertambangan dan energi serta ketersediaan data sumber daya geologi nasional secara berkesinambungan.\n
Meningkatkan usulan rekomendasi Wilayah Kerja Pertambangan (WKP) dan Wilayah Pertambangan (WUP dan WPN) untuk rencana Tata Ruang.\n
Meningkatkan optimalisasi nilai tambah keekonomian dan pemanfaatan potensi sumber daya melalui penerapan kaidah konservasi.\n
Meningkatkan pengelolaan dan pelayanan serta pemanfaatan data informasi potensi sumber daya geologi.\n
Meningkatkan pengelolaan akuntabilitas kinerja organisasi dan kompetensi sumber daya manusia untuk mewujudkan optimalisasi sistem manajemen mutu kelembagaan."
        ]);
    }
}
