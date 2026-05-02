<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Masyarakat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MasyarakatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('masyarakats')->insert([
            [
                'nama'           => 'hesti',
                'alamat'         => 'kp.cijantung',
                'no_telp'        => '0889531615668',
            ],

            [
                'nama'           => 'sintya',
                'alamat'         => 'kp.cijagra',
                'no_telp'        => '088747213876',
            ],

            [
                'nama'           => 'el putra',
                'alamat'         => 'jakarta',
                'no_telp'        => '089781256892'
            ],

             [
                'nama'           => 'mohan',
                'alamat'         => 'bogor',
                'no_telp'        => '087766543290'
            ]
        ]);
    }
}
