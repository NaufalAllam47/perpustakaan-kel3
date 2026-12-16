<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AnggotaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('anggota')->delete();
        
        \DB::table('anggota')->insert(array (
            0 => 
            array (
                'id_anggota' => 'AGT001',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010001',
                'NAMA_ANGGOTA' => 'Rina Aprilia',
                'ALAMAT' => 'Jl. Veteran, Banjarmasin',
                'EMAIL' => 'rina.aprilia@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-19',
            ),
            1 => 
            array (
                'id_anggota' => 'AGT002',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010002',
                'NAMA_ANGGOTA' => 'Muhammad Rizky',
                'ALAMAT' => 'Jl. A. Yani Km 4, Banjarmasin',
                'EMAIL' => 'm.rizky@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-19',
            ),
            2 => 
            array (
                'id_anggota' => 'AGT003',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010003',
                'NAMA_ANGGOTA' => 'Siti Nurhaliza',
                'ALAMAT' => 'Jl. Kayutangi, Banjarmasin',
                'EMAIL' => 'siti.nurhaliza@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-19',
            ),
            3 => 
            array (
                'id_anggota' => 'AGT004',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010004',
                'NAMA_ANGGOTA' => 'Fajar Ramadhan',
                'ALAMAT' => 'Jl. Sultan Adam, Banjarmasin',
                'EMAIL' => 'fajar.r@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-20',
            ),
            4 => 
            array (
                'id_anggota' => 'AGT005',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010005',
                'NAMA_ANGGOTA' => 'Putri Maharani',
                'ALAMAT' => 'Jl. Pangeran Antasari, Banjarmasin',
                'EMAIL' => 'putri.m@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-20',
            ),
            5 => 
            array (
                'id_anggota' => 'AGT006',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010006',
                'NAMA_ANGGOTA' => 'Dimas Saputra',
                'ALAMAT' => 'Jl. Banua Anyar, Banjarmasin',
                'EMAIL' => 'dimas.s@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-20',
            ),
            6 => 
            array (
                'id_anggota' => 'AGT007',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010007',
                'NAMA_ANGGOTA' => 'Aulia Rahmah',
                'ALAMAT' => 'Jl. Gatot Subroto, Banjarmasin',
                'EMAIL' => 'aulia.r@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-21',
            ),
            7 => 
            array (
                'id_anggota' => 'AGT008',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010008',
                'NAMA_ANGGOTA' => 'Bayu Pratama',
                'ALAMAT' => 'Jl. Kuripan, Banjarmasin',
                'EMAIL' => 'bayu.p@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-21',
            ),
            8 => 
            array (
                'id_anggota' => 'AGT009',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => '2401010009',
                'NAMA_ANGGOTA' => 'Nadia Safitri',
                'ALAMAT' => 'Jl. Teluk Dalam, Banjarmasin',
                'EMAIL' => 'nadia.s@mhs.example.ac.id',
                'TGL_DAFTAR' => '2024-08-21',
            ),
            9 => 
            array (
                'id_anggota' => 'AGT010',
                'ID_JENIS' => 'JNS002',
                'NO_INDUK' => '1105078801',
                'NAMA_ANGGOTA' => 'Hasan Basri',
                'ALAMAT' => 'Jl. Pramuka, Banjarmasin',
                'EMAIL' => 'hasan.basri@example.ac.id',
                'TGL_DAFTAR' => '2023-02-01',
            ),
            10 => 
            array (
                'id_anggota' => 'AGT011',
                'ID_JENIS' => 'JNS002',
                'NO_INDUK' => '1112038502',
                'NAMA_ANGGOTA' => 'Siti Aminah',
                'ALAMAT' => 'Jl. Cempaka, Banjarmasin',
                'EMAIL' => 'siti.aminah@example.ac.id',
                'TGL_DAFTAR' => '2023-02-01',
            ),
            11 => 
            array (
                'id_anggota' => 'AGT012',
                'ID_JENIS' => 'JNS002',
                'NO_INDUK' => '1120099001',
                'NAMA_ANGGOTA' => 'Rahmat Hidayat',
                'ALAMAT' => 'Jl. Mulawarman, Banjarmasin',
                'EMAIL' => 'rahmat.h@example.ac.id',
                'TGL_DAFTAR' => '2023-02-01',
            ),
            12 => 
            array (
                'id_anggota' => 'AGT013',
                'ID_JENIS' => 'JNS001',
                'NO_INDUK' => 'c050425004',
                'NAMA_ANGGOTA' => 'Fadli',
                'ALAMAT' => 'jl handil bakti',
                'EMAIL' => 'fadli@com',
                'TGL_DAFTAR' => '2026-12-14',
            ),
        ));
        
        
    }
}