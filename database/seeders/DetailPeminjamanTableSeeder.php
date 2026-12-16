<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DetailPeminjamanTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('detail_peminjaman')->delete();
        
        \DB::table('detail_peminjaman')->insert(array (
            0 => 
            array (
                'id_detail' => 'DTL001',
                'ID_EKSEMPLAR' => 'EKS001',
                'ID_PEMINJAMAN' => 'PJM001',
                'TGL_KEMBALI' => '2025-09-14',
            ),
            1 => 
            array (
                'id_detail' => 'DTL002',
                'ID_EKSEMPLAR' => 'EKS003',
                'ID_PEMINJAMAN' => 'PJM001',
                'TGL_KEMBALI' => '2025-09-18',
            ),
            2 => 
            array (
                'id_detail' => 'DTL003',
                'ID_EKSEMPLAR' => 'EKS005',
                'ID_PEMINJAMAN' => 'PJM002',
                'TGL_KEMBALI' => '2025-09-27',
            ),
            3 => 
            array (
                'id_detail' => 'DTL004',
                'ID_EKSEMPLAR' => 'EKS008',
                'ID_PEMINJAMAN' => 'PJM003',
                'TGL_KEMBALI' => '2025-10-15',
            ),
            4 => 
            array (
                'id_detail' => 'DTL005',
                'ID_EKSEMPLAR' => 'EKS010',
                'ID_PEMINJAMAN' => 'PJM003',
                'TGL_KEMBALI' => '2025-10-13',
            ),
            5 => 
            array (
                'id_detail' => 'DTL006',
                'ID_EKSEMPLAR' => 'EKS012',
                'ID_PEMINJAMAN' => 'PJM004',
                'TGL_KEMBALI' => '2025-10-30',
            ),
            6 => 
            array (
                'id_detail' => 'DTL007',
                'ID_EKSEMPLAR' => 'EKS014',
                'ID_PEMINJAMAN' => 'PJM005',
                'TGL_KEMBALI' => '2025-11-14',
            ),
            7 => 
            array (
                'id_detail' => 'DTL008',
                'ID_EKSEMPLAR' => 'EKS016',
                'ID_PEMINJAMAN' => 'PJM005',
                'TGL_KEMBALI' => '2025-11-10',
            ),
            8 => 
            array (
                'id_detail' => 'DTL009',
                'ID_EKSEMPLAR' => 'EKS002',
                'ID_PEMINJAMAN' => 'PJM006',
                'TGL_KEMBALI' => '2025-11-29',
            ),
            9 => 
            array (
                'id_detail' => 'DTL010',
                'ID_EKSEMPLAR' => 'EKS004',
                'ID_PEMINJAMAN' => 'PJM007',
                'TGL_KEMBALI' => '2025-12-12',
            ),
            10 => 
            array (
                'id_detail' => 'DTL011',
                'ID_EKSEMPLAR' => 'EKS006',
                'ID_PEMINJAMAN' => 'PJM007',
                'TGL_KEMBALI' => '2025-12-10',
            ),
            11 => 
            array (
                'id_detail' => 'DTL012',
                'ID_EKSEMPLAR' => 'EKS017',
                'ID_PEMINJAMAN' => 'PJM008',
                'TGL_KEMBALI' => '2025-12-29',
            ),
            12 => 
            array (
                'id_detail' => 'DTL013',
                'ID_EKSEMPLAR' => 'EKS007',
                'ID_PEMINJAMAN' => 'PJM009',
                'TGL_KEMBALI' => '2026-01-23',
            ),
            13 => 
            array (
                'id_detail' => 'DTL014',
                'ID_EKSEMPLAR' => 'EKS009',
                'ID_PEMINJAMAN' => 'PJM010',
                'TGL_KEMBALI' => '2026-02-12',
            ),
            14 => 
            array (
                'id_detail' => 'DTL015',
                'ID_EKSEMPLAR' => 'EKS011',
                'ID_PEMINJAMAN' => 'PJM010',
                'TGL_KEMBALI' => '2026-02-09',
            ),
            15 => 
            array (
                'id_detail' => 'DTL016',
                'ID_EKSEMPLAR' => 'EKS013',
                'ID_PEMINJAMAN' => 'PJM011',
                'TGL_KEMBALI' => '2026-03-12',
            ),
            16 => 
            array (
                'id_detail' => 'DTL017',
                'ID_EKSEMPLAR' => 'EKS015',
                'ID_PEMINJAMAN' => 'PJM012',
                'TGL_KEMBALI' => '2026-03-30',
            ),
            17 => 
            array (
                'id_detail' => 'DTL018',
                'ID_EKSEMPLAR' => 'EKS018',
                'ID_PEMINJAMAN' => 'PJM012',
                'TGL_KEMBALI' => '2026-03-26',
            ),
            18 => 
            array (
                'id_detail' => 'DTL019',
                'ID_EKSEMPLAR' => 'EKS019',
                'ID_PEMINJAMAN' => 'PJM013',
                'TGL_KEMBALI' => '2026-04-20',
            ),
            19 => 
            array (
                'id_detail' => 'DTL020',
                'ID_EKSEMPLAR' => 'EKS001',
                'ID_PEMINJAMAN' => 'PJM014',
                'TGL_KEMBALI' => '2026-05-14',
            ),
            20 => 
            array (
                'id_detail' => 'DTL021',
                'ID_EKSEMPLAR' => 'EKS020',
                'ID_PEMINJAMAN' => 'PJM014',
                'TGL_KEMBALI' => '2026-05-11',
            ),
            21 => 
            array (
                'id_detail' => 'DTL022',
                'ID_EKSEMPLAR' => 'EKS003',
                'ID_PEMINJAMAN' => 'PJM015',
                'TGL_KEMBALI' => '2026-06-10',
            ),
            22 => 
            array (
                'id_detail' => 'DTL023',
                'ID_EKSEMPLAR' => 'EKS005',
                'ID_PEMINJAMAN' => 'PJM015',
                'TGL_KEMBALI' => '2026-06-08',
            ),
            23 => 
            array (
                'id_detail' => 'DTL024',
                'ID_EKSEMPLAR' => 'EKS008',
                'ID_PEMINJAMAN' => 'PJM016',
                'TGL_KEMBALI' => '2026-08-21',
            ),
            24 => 
            array (
                'id_detail' => 'DTL025',
                'ID_EKSEMPLAR' => 'EKS010',
                'ID_PEMINJAMAN' => 'PJM017',
                'TGL_KEMBALI' => '2026-09-18',
            ),
            25 => 
            array (
                'id_detail' => 'DTL026',
                'ID_EKSEMPLAR' => 'EKS012',
                'ID_PEMINJAMAN' => 'PJM017',
                'TGL_KEMBALI' => '2026-09-14',
            ),
            26 => 
            array (
                'id_detail' => 'DTL027',
                'ID_EKSEMPLAR' => 'EKS014',
                'ID_PEMINJAMAN' => 'PJM018',
                'TGL_KEMBALI' => '2026-10-22',
            ),
            27 => 
            array (
                'id_detail' => 'DTL028',
                'ID_EKSEMPLAR' => 'EKS002',
                'ID_PEMINJAMAN' => 'PJM019',
                'TGL_KEMBALI' => NULL,
            ),
            28 => 
            array (
                'id_detail' => 'DTL029',
                'ID_EKSEMPLAR' => 'EKS004',
                'ID_PEMINJAMAN' => 'PJM019',
                'TGL_KEMBALI' => NULL,
            ),
            29 => 
            array (
                'id_detail' => 'DTL030',
                'ID_EKSEMPLAR' => 'EKS006',
                'ID_PEMINJAMAN' => 'PJM020',
                'TGL_KEMBALI' => NULL,
            ),
            30 => 
            array (
                'id_detail' => 'DTL031',
                'ID_EKSEMPLAR' => 'EKS002',
                'ID_PEMINJAMAN' => 'PJM013',
                'TGL_KEMBALI' => '2026-04-20',
            ),
            31 => 
            array (
                'id_detail' => 'DTL032',
                'ID_EKSEMPLAR' => 'EKS001',
                'ID_PEMINJAMAN' => 'PJM016',
                'TGL_KEMBALI' => '2026-08-19',
            ),
            32 => 
            array (
                'id_detail' => 'DTL033',
                'ID_EKSEMPLAR' => 'EKS001',
                'ID_PEMINJAMAN' => 'PJM021',
                'TGL_KEMBALI' => NULL,
            ),
            33 => 
            array (
                'id_detail' => 'DTL034',
                'ID_EKSEMPLAR' => 'EKS003',
                'ID_PEMINJAMAN' => 'PJM021',
                'TGL_KEMBALI' => NULL,
            ),
            34 => 
            array (
                'id_detail' => 'DTL037',
                'ID_EKSEMPLAR' => 'EKS008',
                'ID_PEMINJAMAN' => 'PJM023',
                'TGL_KEMBALI' => '2026-12-12',
            ),
            35 => 
            array (
                'id_detail' => 'DTL038',
                'ID_EKSEMPLAR' => 'EKS010',
                'ID_PEMINJAMAN' => 'PJM023',
                'TGL_KEMBALI' => NULL,
            ),
            36 => 
            array (
                'id_detail' => 'DTL039',
                'ID_EKSEMPLAR' => 'EKS007',
                'ID_PEMINJAMAN' => 'PJM024',
                'TGL_KEMBALI' => '2026-12-12',
            ),
            37 => 
            array (
                'id_detail' => 'DTL040',
                'ID_EKSEMPLAR' => 'EKS013',
                'ID_PEMINJAMAN' => 'PJM025',
                'TGL_KEMBALI' => '2026-12-12',
            ),
            38 => 
            array (
                'id_detail' => 'DTL041',
                'ID_EKSEMPLAR' => 'EKS021',
                'ID_PEMINJAMAN' => 'PJM026',
                'TGL_KEMBALI' => '2026-12-14',
            ),
        ));
        
        
    }
}