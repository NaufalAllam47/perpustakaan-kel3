<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JudulPengarangTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('judul_pengarang')->delete();
        
        \DB::table('judul_pengarang')->insert(array (
            0 => 
            array (
                'ID_PENGARANG' => 'PGR001',
                'ID_JUDUL' => 'JDL001',
                'URUTAN_PENGARANG' => 1,
            ),
            1 => 
            array (
                'ID_PENGARANG' => 'PGR001',
                'ID_JUDUL' => 'JDL002',
                'URUTAN_PENGARANG' => 2,
            ),
            2 => 
            array (
                'ID_PENGARANG' => 'PGR002',
                'ID_JUDUL' => 'JDL001',
                'URUTAN_PENGARANG' => 2,
            ),
            3 => 
            array (
                'ID_PENGARANG' => 'PGR002',
                'ID_JUDUL' => 'JDL009',
                'URUTAN_PENGARANG' => 1,
            ),
            4 => 
            array (
                'ID_PENGARANG' => 'PGR003',
                'ID_JUDUL' => 'JDL002',
                'URUTAN_PENGARANG' => 1,
            ),
            5 => 
            array (
                'ID_PENGARANG' => 'PGR004',
                'ID_JUDUL' => 'JDL003',
                'URUTAN_PENGARANG' => 1,
            ),
            6 => 
            array (
                'ID_PENGARANG' => 'PGR004',
                'ID_JUDUL' => 'JDL010',
                'URUTAN_PENGARANG' => 1,
            ),
            7 => 
            array (
                'ID_PENGARANG' => 'PGR005',
                'ID_JUDUL' => 'JDL004',
                'URUTAN_PENGARANG' => 1,
            ),
            8 => 
            array (
                'ID_PENGARANG' => 'PGR006',
                'ID_JUDUL' => 'JDL004',
                'URUTAN_PENGARANG' => 2,
            ),
            9 => 
            array (
                'ID_PENGARANG' => 'PGR006',
                'ID_JUDUL' => 'JDL011',
                'URUTAN_PENGARANG' => 1,
            ),
            10 => 
            array (
                'ID_PENGARANG' => 'PGR007',
                'ID_JUDUL' => 'JDL005',
                'URUTAN_PENGARANG' => 1,
            ),
            11 => 
            array (
                'ID_PENGARANG' => 'PGR008',
                'ID_JUDUL' => 'JDL005',
                'URUTAN_PENGARANG' => 2,
            ),
            12 => 
            array (
                'ID_PENGARANG' => 'PGR008',
                'ID_JUDUL' => 'JDL012',
                'URUTAN_PENGARANG' => 2,
            ),
            13 => 
            array (
                'ID_PENGARANG' => 'PGR009',
                'ID_JUDUL' => 'JDL006',
                'URUTAN_PENGARANG' => 1,
            ),
            14 => 
            array (
                'ID_PENGARANG' => 'PGR009',
                'ID_JUDUL' => 'JDL009',
                'URUTAN_PENGARANG' => 2,
            ),
            15 => 
            array (
                'ID_PENGARANG' => 'PGR010',
                'ID_JUDUL' => 'JDL007',
                'URUTAN_PENGARANG' => 1,
            ),
            16 => 
            array (
                'ID_PENGARANG' => 'PGR010',
                'ID_JUDUL' => 'JDL010',
                'URUTAN_PENGARANG' => 2,
            ),
            17 => 
            array (
                'ID_PENGARANG' => 'PGR011',
                'ID_JUDUL' => 'JDL007',
                'URUTAN_PENGARANG' => 2,
            ),
            18 => 
            array (
                'ID_PENGARANG' => 'PGR011',
                'ID_JUDUL' => 'JDL011',
                'URUTAN_PENGARANG' => 2,
            ),
            19 => 
            array (
                'ID_PENGARANG' => 'PGR012',
                'ID_JUDUL' => 'JDL008',
                'URUTAN_PENGARANG' => 1,
            ),
            20 => 
            array (
                'ID_PENGARANG' => 'PGR012',
                'ID_JUDUL' => 'JDL012',
                'URUTAN_PENGARANG' => 1,
            ),
        ));
        
        
    }
}