<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PeminjamanTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('peminjaman')->delete();
        
        \DB::table('peminjaman')->insert(array (
            0 => 
            array (
                'id_peminjaman' => 'PJM001',
                'ID_ANGGOTA' => 'AGT001',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2025-09-08',
                'TGL_BATAS_KEMBALI' => '2025-09-15',
            ),
            1 => 
            array (
                'id_peminjaman' => 'PJM002',
                'ID_ANGGOTA' => 'AGT002',
                'ID_PETUGAS' => 'PTG002',
                'TGL_PINJAM' => '2025-09-15',
                'TGL_BATAS_KEMBALI' => '2025-09-22',
            ),
            2 => 
            array (
                'id_peminjaman' => 'PJM003',
                'ID_ANGGOTA' => 'AGT003',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2025-10-06',
                'TGL_BATAS_KEMBALI' => '2025-10-13',
            ),
            3 => 
            array (
                'id_peminjaman' => 'PJM004',
                'ID_ANGGOTA' => 'AGT010',
                'ID_PETUGAS' => 'PTG003',
                'TGL_PINJAM' => '2025-10-13',
                'TGL_BATAS_KEMBALI' => '2025-10-27',
            ),
            4 => 
            array (
                'id_peminjaman' => 'PJM005',
                'ID_ANGGOTA' => 'AGT004',
                'ID_PETUGAS' => 'PTG002',
                'TGL_PINJAM' => '2025-11-03',
                'TGL_BATAS_KEMBALI' => '2025-11-10',
            ),
            5 => 
            array (
                'id_peminjaman' => 'PJM006',
                'ID_ANGGOTA' => 'AGT005',
                'ID_PETUGAS' => 'PTG004',
                'TGL_PINJAM' => '2025-11-17',
                'TGL_BATAS_KEMBALI' => '2025-11-24',
            ),
            6 => 
            array (
                'id_peminjaman' => 'PJM007',
                'ID_ANGGOTA' => 'AGT006',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2025-12-01',
                'TGL_BATAS_KEMBALI' => '2025-12-08',
            ),
            7 => 
            array (
                'id_peminjaman' => 'PJM008',
                'ID_ANGGOTA' => 'AGT011',
                'ID_PETUGAS' => 'PTG003',
                'TGL_PINJAM' => '2025-12-08',
                'TGL_BATAS_KEMBALI' => '2025-12-22',
            ),
            8 => 
            array (
                'id_peminjaman' => 'PJM009',
                'ID_ANGGOTA' => 'AGT007',
                'ID_PETUGAS' => 'PTG005',
                'TGL_PINJAM' => '2026-01-12',
                'TGL_BATAS_KEMBALI' => '2026-01-19',
            ),
            9 => 
            array (
                'id_peminjaman' => 'PJM010',
                'ID_ANGGOTA' => 'AGT008',
                'ID_PETUGAS' => 'PTG002',
                'TGL_PINJAM' => '2026-02-02',
                'TGL_BATAS_KEMBALI' => '2026-02-09',
            ),
            10 => 
            array (
                'id_peminjaman' => 'PJM011',
                'ID_ANGGOTA' => 'AGT012',
                'ID_PETUGAS' => 'PTG003',
                'TGL_PINJAM' => '2026-02-23',
                'TGL_BATAS_KEMBALI' => '2026-03-09',
            ),
            11 => 
            array (
                'id_peminjaman' => 'PJM012',
                'ID_ANGGOTA' => 'AGT009',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-03-16',
                'TGL_BATAS_KEMBALI' => '2026-03-23',
            ),
            12 => 
            array (
                'id_peminjaman' => 'PJM013',
                'ID_ANGGOTA' => 'AGT001',
                'ID_PETUGAS' => 'PTG004',
                'TGL_PINJAM' => '2026-04-06',
                'TGL_BATAS_KEMBALI' => '2026-04-13',
            ),
            13 => 
            array (
                'id_peminjaman' => 'PJM014',
                'ID_ANGGOTA' => 'AGT002',
                'ID_PETUGAS' => 'PTG005',
                'TGL_PINJAM' => '2026-05-04',
                'TGL_BATAS_KEMBALI' => '2026-05-11',
            ),
            14 => 
            array (
                'id_peminjaman' => 'PJM015',
                'ID_ANGGOTA' => 'AGT003',
                'ID_PETUGAS' => 'PTG002',
                'TGL_PINJAM' => '2026-06-01',
                'TGL_BATAS_KEMBALI' => '2026-06-08',
            ),
            15 => 
            array (
                'id_peminjaman' => 'PJM016',
                'ID_ANGGOTA' => 'AGT004',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-08-10',
                'TGL_BATAS_KEMBALI' => '2026-08-17',
            ),
            16 => 
            array (
                'id_peminjaman' => 'PJM017',
                'ID_ANGGOTA' => 'AGT005',
                'ID_PETUGAS' => 'PTG003',
                'TGL_PINJAM' => '2026-09-07',
                'TGL_BATAS_KEMBALI' => '2026-09-14',
            ),
            17 => 
            array (
                'id_peminjaman' => 'PJM018',
                'ID_ANGGOTA' => 'AGT010',
                'ID_PETUGAS' => 'PTG004',
                'TGL_PINJAM' => '2026-10-05',
                'TGL_BATAS_KEMBALI' => '2026-10-19',
            ),
            18 => 
            array (
                'id_peminjaman' => 'PJM019',
                'ID_ANGGOTA' => 'AGT006',
                'ID_PETUGAS' => 'PTG002',
                'TGL_PINJAM' => '2026-11-02',
                'TGL_BATAS_KEMBALI' => '2026-11-09',
            ),
            19 => 
            array (
                'id_peminjaman' => 'PJM020',
                'ID_ANGGOTA' => 'AGT007',
                'ID_PETUGAS' => 'PTG005',
                'TGL_PINJAM' => '2026-11-23',
                'TGL_BATAS_KEMBALI' => '2026-11-30',
            ),
            20 => 
            array (
                'id_peminjaman' => 'PJM021',
                'ID_ANGGOTA' => 'AGT001',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-12-12',
                'TGL_BATAS_KEMBALI' => '2026-12-19',
            ),
            21 => 
            array (
                'id_peminjaman' => 'PJM023',
                'ID_ANGGOTA' => 'AGT010',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-12-12',
                'TGL_BATAS_KEMBALI' => '2026-12-26',
            ),
            22 => 
            array (
                'id_peminjaman' => 'PJM024',
                'ID_ANGGOTA' => 'AGT001',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-12-12',
                'TGL_BATAS_KEMBALI' => '2026-12-19',
            ),
            23 => 
            array (
                'id_peminjaman' => 'PJM025',
                'ID_ANGGOTA' => 'AGT006',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-12-01',
                'TGL_BATAS_KEMBALI' => '2026-12-08',
            ),
            24 => 
            array (
                'id_peminjaman' => 'PJM026',
                'ID_ANGGOTA' => 'AGT013',
                'ID_PETUGAS' => 'PTG001',
                'TGL_PINJAM' => '2026-12-14',
                'TGL_BATAS_KEMBALI' => '2026-12-21',
            ),
        ));
        
        
    }
}