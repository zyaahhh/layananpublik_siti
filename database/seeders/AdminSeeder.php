<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Admin::firstOrCreate(
            ['nama' => 'Siti'], 
            [
                'username' => 'sytsyt',
                'password' => bcrypt('221207'),
                'no_telp'  => '08995809779'
            ]
        );

        Admin::firstOrCreate(
            ['nama' => 'Giva '], 
            [
                'username' => 'givgiv',
                'password' => bcrypt('40408'),
                'no_telp'  => '081234567891'
            ]
        );

         Admin::firstOrCreate(
            ['nama' => 'Fattah '], 
            [
                'username' => 'fatso',
                'password' => bcrypt('210405'),
                'no_telp'  => '091234567891'
            ]
        );
    }
}
