<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PenerbitTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('penerbit')->delete();
        
        \DB::table('penerbit')->insert(array (
            0 => 
            array (
                'id_penerbit' => 'PNB001',
                'NAMA_PENERBIT' => 'Informatika',
                'ALAMAT' => 'Jl. Palasari No. 7',
                'KOTA' => 'Bandung',
            ),
            1 => 
            array (
                'id_penerbit' => 'PNB002',
                'NAMA_PENERBIT' => 'Andi Offset',
                'ALAMAT' => 'Jl. Beo No. 38',
                'KOTA' => 'Yogyakarta',
            ),
            2 => 
            array (
                'id_penerbit' => 'PNB003',
                'NAMA_PENERBIT' => 'Elex Media Komputindo',
                'ALAMAT' => 'Jl. Palmerah Barat No. 29',
                'KOTA' => 'Jakarta',
            ),
            3 => 
            array (
                'id_penerbit' => 'PNB004',
                'NAMA_PENERBIT' => 'Gramedia Pustaka Utama',
                'ALAMAT' => 'Jl. Palmerah Barat No. 29',
                'KOTA' => 'Jakarta',
            ),
            4 => 
            array (
                'id_penerbit' => 'PNB005',
                'NAMA_PENERBIT' => 'Erlangga',
                'ALAMAT' => 'Jl. H. Baping No. 100',
                'KOTA' => 'Jakarta',
            ),
            5 => 
            array (
                'id_penerbit' => 'PNB006',
                'NAMA_PENERBIT' => 'Deepublish',
                'ALAMAT' => 'Jl. Rajawali No. 21',
                'KOTA' => 'Yogyakarta',
            ),
            6 => 
            array (
                'id_penerbit' => 'PNB007',
                'NAMA_PENERBIT' => 'Graha Ilmu',
                'ALAMAT' => 'Jl. Kaliurang Km 5',
                'KOTA' => 'Yogyakarta',
            ),
            7 => 
            array (
                'id_penerbit' => 'PNB008',
                'NAMA_PENERBIT' => 'Salemba Empat',
                'ALAMAT' => 'Jl. Raya Lenteng Agung',
                'KOTA' => 'Jakarta',
            ),
            8 => 
            array (
                'id_penerbit' => 'PNB009',
                'NAMA_PENERBIT' => 'Pustaka Pelajar',
                'ALAMAT' => 'Jl. Sukun Raya No. 20',
                'KOTA' => 'Yogyakarta',
            ),
            9 => 
            array (
                'id_penerbit' => 'PNB010',
                'NAMA_PENERBIT' => 'Lokomedia',
                'ALAMAT' => 'Jl. Kaliurang Km 9',
                'KOTA' => 'Yogyakarta',
            ),
        ));
        
        
    }
}