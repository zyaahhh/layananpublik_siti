<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('layanans')->insert([
   
    [
        'tgl'=> '2026-03-14',
        'id_admin' => '1',
        'nama_layanan' => 'Permohonan Data Mineral',
        'deskripsi' => 'Layanan permintaan data sumber daya mineral ',
        'syarat' => '1. Surat permohonan resmi
                     2. Fotocopy identitas pemohon
                     3. Isi formulir verifiaksi ',
        'alur' => '1. Ajukan permohonan
                   2. Upload persyaratan
                   3. Verifikasi petugas 
                   4. Data diberikan'
    ],
   [
        'tgl' => '2022-09-13',
        'id_admin' => '2',
        'nama_layanan' => 'Permohonan Data Batubara',
        'deskripsi' => 'Layanan penyediaan data terkait sumber daya dan cadangan batubara.',
        'syarat' => '1. Surat permohonan resmi
                     2. Identitas pemohon
                     3. Dokumen pendukung penggunaan data',
        'alur' => '1. Pengajuan permohonan
                   2. Pemeriksaan dokumen oleh admin
                   3. Proses verifikasi
                   4. Data batubara diserahkan'
  ],
    [
        'tgl'=> '2023-08-22',
        'id_admin' => '3',
        'nama_layanan' => 'Permohonan Data Panas Bumi',
        'deskripsi' => 'Layanan untuk mendapatkan data potensi dan pemanfaatan panas bumi.',
        'syarat' => '1. Formulir permohonan
                     2. Fotocopy identitas
                     3. Surat tujuan penggunaan data',
        'alur' => '1. Pemohon mengisi formulir
                   2. Upload atau serahkan dokumen
                   3. Admin melakukan verifikasi
                   4. Data panas bumi diberikan'
  ],
    [
        'tgl' => '2024-05-14',
        'id_admin' => '3',
        'nama_layanan' => 'Informasi Potensi Sumber Daya',
        'deskripsi' => 'Layanan informasi umum mengenai potensi sumber daya mineral, batubara, dan panas bumi.',
        'syarat' => '1. Mengisi formulir permintaan informasi
                     2. Menyertakan identitas diri',
        'alur' => '1. Pemohon mengajukan permintaan informasi
                   2. Admin memproses permintaan
                   3. Data disiapkan
                   4. Informasi disampaikan kepada pemohon'
    ],
   [
    'tgl' => '2025-11-5',
    'id_admin' => '1',
    'nama_layanan' => 'Permintaan Surat Keterangan Data',
    'deskripsi' => 'Layanan untuk memperoleh surat keterangan terkait data sumber daya mineral, batubara, dan panas bumi.',
    'syarat' => '1. Surat permohonan
                 2. Identitas pemohon
                 3. Tujuan permintaan',
    'alur' => '1. Pemohon mengajukan permohonan
               2. Admin memeriksa dokumen
               3. Proses verifikasi
               4. Surat keterangan diterbitkan'
        ]
      ]);
    }
}
