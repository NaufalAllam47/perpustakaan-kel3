<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JudulBukuTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('judul_buku')->delete();
        
        \DB::table('judul_buku')->insert(array (
            0 => 
            array (
                'id_judul' => 'JDL001',
                'ID_PENERBIT' => 'PNB001',
                'ID_KATEGORI' => 'KTG001',
                'ISBN' => '978-602-0001-01-1',
                'JUDUL' => 'Sistem Basis Data untuk Pemula',
                'TAHUN_TERBIT' => 2021,
            ),
            1 => 
            array (
                'id_judul' => 'JDL002',
                'ID_PENERBIT' => 'PNB002',
                'ID_KATEGORI' => 'KTG001',
                'ISBN' => '978-602-0001-02-8',
                'JUDUL' => 'Administrasi Basis Data MySQL',
                'TAHUN_TERBIT' => 2022,
            ),
            2 => 
            array (
                'id_judul' => 'JDL003',
                'ID_PENERBIT' => 'PNB001',
                'ID_KATEGORI' => 'KTG002',
                'ISBN' => '978-602-0001-03-5',
                'JUDUL' => 'Dasar Jaringan Komputer',
                'TAHUN_TERBIT' => 2020,
            ),
            3 => 
            array (
                'id_judul' => 'JDL004',
                'ID_PENERBIT' => 'PNB003',
                'ID_KATEGORI' => 'KTG002',
                'ISBN' => '978-602-0001-04-2',
                'JUDUL' => 'Keamanan Jaringan Praktis',
                'TAHUN_TERBIT' => 2023,
            ),
            4 => 
            array (
                'id_judul' => 'JDL005',
                'ID_PENERBIT' => 'PNB002',
                'ID_KATEGORI' => 'KTG003',
                'ISBN' => '978-602-0001-05-9',
                'JUDUL' => 'Pemrograman Web dengan PHP',
                'TAHUN_TERBIT' => 2021,
            ),
            5 => 
            array (
                'id_judul' => 'JDL006',
                'ID_PENERBIT' => 'PNB006',
                'ID_KATEGORI' => 'KTG003',
                'ISBN' => '978-602-0001-06-6',
                'JUDUL' => 'Algoritma dan Pemrograman Python',
                'TAHUN_TERBIT' => 2022,
            ),
            6 => 
            array (
                'id_judul' => 'JDL007',
                'ID_PENERBIT' => 'PNB004',
                'ID_KATEGORI' => 'KTG004',
                'ISBN' => '978-602-0001-07-3',
                'JUDUL' => 'Rekayasa Perangkat Lunak Modern',
                'TAHUN_TERBIT' => 2019,
            ),
            7 => 
            array (
                'id_judul' => 'JDL008',
                'ID_PENERBIT' => 'PNB007',
                'ID_KATEGORI' => 'KTG005',
                'ISBN' => '978-602-0001-08-0',
                'JUDUL' => 'Sistem Operasi Linux',
                'TAHUN_TERBIT' => 2020,
            ),
            8 => 
            array (
                'id_judul' => 'JDL009',
                'ID_PENERBIT' => 'PNB003',
                'ID_KATEGORI' => 'KTG006',
                'ISBN' => '978-602-0001-09-7',
                'JUDUL' => 'Pengantar Kecerdasan Buatan',
                'TAHUN_TERBIT' => 2023,
            ),
            9 => 
            array (
                'id_judul' => 'JDL010',
                'ID_PENERBIT' => 'PNB005',
                'ID_KATEGORI' => 'KTG007',
                'ISBN' => '978-602-0001-10-3',
                'JUDUL' => 'Matematika Diskrit',
                'TAHUN_TERBIT' => 2018,
            ),
            10 => 
            array (
                'id_judul' => 'JDL011',
                'ID_PENERBIT' => 'PNB008',
                'ID_KATEGORI' => 'KTG008',
                'ISBN' => '978-602-0001-11-0',
                'JUDUL' => 'Manajemen Proyek TI',
                'TAHUN_TERBIT' => 2021,
            ),
            11 => 
            array (
                'id_judul' => 'JDL012',
                'ID_PENERBIT' => 'PNB009',
                'ID_KATEGORI' => 'KTG009',
                'ISBN' => '978-602-0001-12-7',
                'JUDUL' => 'Bahasa Inggris untuk Teknik Informatika',
                'TAHUN_TERBIT' => 2020,
            ),
            12 => 
            array (
                'id_judul' => 'JDL013',
                'ID_PENERBIT' => 'PNB004',
                'ID_KATEGORI' => 'KTG009',
                'ISBN' => '978-602-0001-12-8',
                'JUDUL' => '3267MDPL',
                'TAHUN_TERBIT' => 2026,
            ),
            13 => 
            array (
                'id_judul' => 'JDL014',
                'ID_PENERBIT' => 'PNB005',
                'ID_KATEGORI' => 'KTG002',
                'ISBN' => '12939848484',
                'JUDUL' => 'Cisco',
                'TAHUN_TERBIT' => 2026,
            ),
        ));
        
        
    }
}