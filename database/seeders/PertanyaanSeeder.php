<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Pertanyaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PertanyaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pertanyaans')->insert([
    [
        'tgl' => '2026-03-14',
        'id_masyarakat' => '1',
        'id_admin' => '1',
        'isi_pertanyaan' => 'Apakah data panas bumi tersedia untuk umum?',
        'jawaban' => 'Sebagian data tersedia untuk publik, sementara data detail memerlukan izin',
        'status' => 'sudah'
    ],
    [
        'tgl' => '2022-03-22',
        'id_masyarakat' => '3',
        'id_admin' => '2',
        'isi_pertanyaan' => 'Bagaimana cara mendapatkan data batubara?',
        'jawaban' => 'Silakan membawa surat permohonan dan identitas ke kantor untuk diproses.',
        'status' => 'sudah'
    ],
    [
        'tgl' => '2026-03-31',
        'id_masyarakat' => '2',
        'id_admin' => '2',
        'isi_pertanyaan' => 'Apa saja layanan yang tersedia di PSDMBP?',
        'jawaban' => null,
        'status' => 'menunggu'
    ],
    [
        'tgl' => '2024-03-27',
        'id_masyarakat' => '4',
        'id_admin' => '3',
        'isi_pertanyaan' => 'Apa saja syarat untuk permohonan data mineral?',
        'jawaban' => 'Syaratnya meliputi surat permohonan resmi, identitas, dan tujuan penggunaan data.',
        'status' => 'sudah'
    ],
    [
        'tgl' => '2023-01-10',
        'id_masyarakat' => '3',
        'id_admin' => '1',
        'isi_pertanyaan' => 'Berapa lama proses permintaan data diproses?',
        'jawaban' => null,
        'status' => 'menunggu'
    ]
]);
    }
}
