<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PengarangTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pengarang')->delete();
        
        \DB::table('pengarang')->insert(array (
            0 => 
            array (
                'id_pengarang' => 'PGR001',
                'NAMA_PENGARANG' => 'Budi Santoso',
                'EMAIL' => 'budi.santoso@example.ac.id',
            ),
            1 => 
            array (
                'id_pengarang' => 'PGR002',
                'NAMA_PENGARANG' => 'Siti Rahmawati',
                'EMAIL' => 'siti.rahmawati@example.ac.id',
            ),
            2 => 
            array (
                'id_pengarang' => 'PGR003',
                'NAMA_PENGARANG' => 'Ahmad Fauzi',
                'EMAIL' => NULL,
            ),
            3 => 
            array (
                'id_pengarang' => 'PGR004',
                'NAMA_PENGARANG' => 'Dewi Lestari Putri',
                'EMAIL' => 'dewi.putri@example.ac.id',
            ),
            4 => 
            array (
                'id_pengarang' => 'PGR005',
                'NAMA_PENGARANG' => 'Rudi Hartono',
                'EMAIL' => NULL,
            ),
            5 => 
            array (
                'id_pengarang' => 'PGR006',
                'NAMA_PENGARANG' => 'Nurul Hidayah',
                'EMAIL' => 'nurul.hidayah@example.ac.id',
            ),
            6 => 
            array (
                'id_pengarang' => 'PGR007',
                'NAMA_PENGARANG' => 'Hendra Wijaya',
                'EMAIL' => NULL,
            ),
            7 => 
            array (
                'id_pengarang' => 'PGR008',
                'NAMA_PENGARANG' => 'Maya Sari',
                'EMAIL' => 'maya.sari@example.ac.id',
            ),
            8 => 
            array (
                'id_pengarang' => 'PGR009',
                'NAMA_PENGARANG' => 'Irfan Maulana',
                'EMAIL' => NULL,
            ),
            9 => 
            array (
                'id_pengarang' => 'PGR010',
                'NAMA_PENGARANG' => 'Lina Marlina',
                'EMAIL' => 'lina.marlina@example.ac.id',
            ),
            10 => 
            array (
                'id_pengarang' => 'PGR011',
                'NAMA_PENGARANG' => 'Agus Prasetyo',
                'EMAIL' => NULL,
            ),
            11 => 
            array (
                'id_pengarang' => 'PGR012',
                'NAMA_PENGARANG' => 'Yuliani Safitri',
                'EMAIL' => 'yuliani.safitri@example.ac.id',
            ),
        ));
        
        
    }
}