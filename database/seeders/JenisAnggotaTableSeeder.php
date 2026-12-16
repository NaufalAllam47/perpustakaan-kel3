<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JenisAnggotaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('jenis_anggota')->delete();
        
        \DB::table('jenis_anggota')->insert(array (
            0 => 
            array (
                'id_jenis' => 'JNS001',
                'NAMA_JENIS' => 'mahasiswa',
                'BATAS_PINJAM' => 3,
                'LAMA_PINJAM_HARI' => 7,
                'TARIF_DENDA_PER_HARI' => '1000.00',
            ),
            1 => 
            array (
                'id_jenis' => 'JNS002',
                'NAMA_JENIS' => 'dosen',
                'BATAS_PINJAM' => 5,
                'LAMA_PINJAM_HARI' => 14,
                'TARIF_DENDA_PER_HARI' => '1000.00',
            ),
        ));
        
        
    }
}