<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PetugasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('petugas')->delete();
        
        \DB::table('petugas')->insert(array (
            0 => 
            array (
                'id_petugas' => 'PTG001',
                'NAMA_PETUGAS' => 'Andi Wijaya',
                'NO_TELEPON' => '081250000001',
            ),
            1 => 
            array (
                'id_petugas' => 'PTG002',
                'NAMA_PETUGAS' => 'Lestari Ningsih',
                'NO_TELEPON' => '081250000002',
            ),
            2 => 
            array (
                'id_petugas' => 'PTG003',
                'NAMA_PETUGAS' => 'Budi Hartanto',
                'NO_TELEPON' => '081250000003',
            ),
            3 => 
            array (
                'id_petugas' => 'PTG004',
                'NAMA_PETUGAS' => 'Maria Ulfa',
                'NO_TELEPON' => '081250000004',
            ),
            4 => 
            array (
                'id_petugas' => 'PTG005',
                'NAMA_PETUGAS' => 'Joko Susilo',
                'NO_TELEPON' => '081250000005',
            ),
            5 => 
            array (
                'id_petugas' => 'PTG006',
                'NAMA_PETUGAS' => 'Ratna Dewi',
                'NO_TELEPON' => '081250000006',
            ),
            6 => 
            array (
                'id_petugas' => 'PTG007',
                'NAMA_PETUGAS' => 'Eko Prasetyo',
                'NO_TELEPON' => '081250000007',
            ),
            7 => 
            array (
                'id_petugas' => 'PTG008',
                'NAMA_PETUGAS' => 'Fitriani',
                'NO_TELEPON' => '081250000008',
            ),
            8 => 
            array (
                'id_petugas' => 'PTG009',
                'NAMA_PETUGAS' => 'Hendra Gunawan',
                'NO_TELEPON' => '081250000009',
            ),
            9 => 
            array (
                'id_petugas' => 'PTG010',
                'NAMA_PETUGAS' => 'Yanti Rahayu',
                'NO_TELEPON' => '081250000010',
            ),
        ));
        
        
    }
}