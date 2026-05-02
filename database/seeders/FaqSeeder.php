<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('faqs')->insert([
    [
        'id_admin' => 1,
        'pertanyaan_faq' => 'Berapa lama proses verifikasi permohonan data?',
        'jawaban_faq' => 'Proses verifikasi membutuhkan waktu 3-5 hari. ',
        'tgl_dibuat' => '2026-03-14'
    ],
    [
        'id_admin' => 2,
        'pertanyaan_faq' => 'Apakah layanan permintaan data dikenakan biaya?',
        'jawaban_faq' => 'Untuk informasi lebih lanjut terkait biaya, pemohon dapat langsung menanyakan kepada petugas di kantor PSDMBP.',
        'tgl_dibuat' => '2023-03-21'
    ],
    [
        'id_admin' => 3,
        'pertanyaan_faq' => 'Berapa lama proses permohonan data diproses?',
        'jawaban_faq' => 'Proses permohonan data biasanya memerlukan waktu beberapa hari kerja tergantung kelengkapan dokumen.',
        'tgl_dibuat' => '2026-04-02'
    ],
    [
        'id_admin' => 3,
        'pertanyaan_faq' => 'Apakah masyarakat bisa mendapatkan informasi tanpa datang langsung?',
        'jawaban_faq' => 'Masyarakat dapat menghubungi melalui telepon untuk mendapatkan informasi awal sebelum datang ke kantor.',
        'tgl_dibuat' => '2022-05-23'
    ],
    [
        'id_admin' => 1,
        'pertanyaan_faq' => 'Apa saja syarat untuk permintaan data batubara?',
        'jawaban_faq' => 'Syarat meliputi surat permohonan resmi, identitas pemohon, dan dokumen pendukung sesuai kebutuhan.',
        'tgl_dibuat' => '2022-08-24'
    ]
]);
    }
}
