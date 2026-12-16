<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kategori')->delete();
        
        \DB::table('kategori')->insert(array (
            0 => 
            array (
                'id_kategori' => 'KTG009',
                'NAMA_KATEGORI' => 'Bahasa Inggris',
            ),
            1 => 
            array (
                'id_kategori' => 'KTG001',
                'NAMA_KATEGORI' => 'Basis Data',
            ),
            2 => 
            array (
                'id_kategori' => 'KTG010',
                'NAMA_KATEGORI' => 'Elektronika',
            ),
            3 => 
            array (
                'id_kategori' => 'KTG002',
                'NAMA_KATEGORI' => 'Jaringan Komputer',
            ),
            4 => 
            array (
                'id_kategori' => 'KTG006',
                'NAMA_KATEGORI' => 'Kecerdasan Buatan',
            ),
            5 => 
            array (
                'id_kategori' => 'KTG008',
                'NAMA_KATEGORI' => 'Manajemen',
            ),
            6 => 
            array (
                'id_kategori' => 'KTG007',
                'NAMA_KATEGORI' => 'Matematika',
            ),
            7 => 
            array (
                'id_kategori' => 'KTG003',
                'NAMA_KATEGORI' => 'Pemrograman',
            ),
            8 => 
            array (
                'id_kategori' => 'KTG004',
                'NAMA_KATEGORI' => 'Rekayasa Perangkat Lunak',
            ),
            9 => 
            array (
                'id_kategori' => 'KTG005',
                'NAMA_KATEGORI' => 'Sistem Operasi',
            ),
        ));
        
        
    }
}