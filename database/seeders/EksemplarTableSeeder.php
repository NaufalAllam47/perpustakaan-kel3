<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EksemplarTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('eksemplar')->delete();
        
        \DB::table('eksemplar')->insert(array (
            0 => 
            array (
                'id_eksemplar' => 'EKS001',
                'ID_JUDUL' => 'JDL001',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'A-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            1 => 
            array (
                'id_eksemplar' => 'EKS002',
                'ID_JUDUL' => 'JDL001',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'A-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            2 => 
            array (
                'id_eksemplar' => 'EKS003',
                'ID_JUDUL' => 'JDL002',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'A-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            3 => 
            array (
                'id_eksemplar' => 'EKS004',
                'ID_JUDUL' => 'JDL002',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'A-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            4 => 
            array (
                'id_eksemplar' => 'EKS005',
                'ID_JUDUL' => 'JDL003',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'B-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            5 => 
            array (
                'id_eksemplar' => 'EKS006',
                'ID_JUDUL' => 'JDL003',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'B-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            6 => 
            array (
                'id_eksemplar' => 'EKS007',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'rusak ringan',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            7 => 
            array (
                'id_eksemplar' => 'EKS008',
                'ID_JUDUL' => 'JDL005',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'C-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            8 => 
            array (
                'id_eksemplar' => 'EKS009',
                'ID_JUDUL' => 'JDL005',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'C-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            9 => 
            array (
                'id_eksemplar' => 'EKS010',
                'ID_JUDUL' => 'JDL006',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'C-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'dipinjam',
            ),
            10 => 
            array (
                'id_eksemplar' => 'EKS011',
                'ID_JUDUL' => 'JDL006',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'C-02',
                'KONDISI' => 'rusak ringan',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            11 => 
            array (
                'id_eksemplar' => 'EKS012',
                'ID_JUDUL' => 'JDL007',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'D-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            12 => 
            array (
                'id_eksemplar' => 'EKS013',
                'ID_JUDUL' => 'JDL008',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'D-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            13 => 
            array (
                'id_eksemplar' => 'EKS014',
                'ID_JUDUL' => 'JDL009',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'E-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            14 => 
            array (
                'id_eksemplar' => 'EKS015',
                'ID_JUDUL' => 'JDL009',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'E-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            15 => 
            array (
                'id_eksemplar' => 'EKS016',
                'ID_JUDUL' => 'JDL010',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'E-02',
                'KONDISI' => 'rusak ringan',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            16 => 
            array (
                'id_eksemplar' => 'EKS017',
                'ID_JUDUL' => 'JDL011',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'F-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            17 => 
            array (
                'id_eksemplar' => 'EKS018',
                'ID_JUDUL' => 'JDL012',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'F-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            18 => 
            array (
                'id_eksemplar' => 'EKS019',
                'ID_JUDUL' => 'JDL002',
                'NO_EKSEMPLAR' => 3,
                'LOKASI_RAK' => 'A-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            19 => 
            array (
                'id_eksemplar' => 'EKS020',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            20 => 
            array (
                'id_eksemplar' => 'EKS021',
                'ID_JUDUL' => 'JDL013',
                'NO_EKSEMPLAR' => 2,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            21 => 
            array (
                'id_eksemplar' => 'EKS022',
                'ID_JUDUL' => 'JDL001',
                'NO_EKSEMPLAR' => 3,
                'LOKASI_RAK' => 'A-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            22 => 
            array (
                'id_eksemplar' => 'EKS023',
                'ID_JUDUL' => 'JDL014',
                'NO_EKSEMPLAR' => 1,
                'LOKASI_RAK' => 'D-01',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            23 => 
            array (
                'id_eksemplar' => 'EKS024',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 3,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            24 => 
            array (
                'id_eksemplar' => 'EKS025',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 4,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            25 => 
            array (
                'id_eksemplar' => 'EKS026',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 5,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            26 => 
            array (
                'id_eksemplar' => 'EKS027',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 6,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            27 => 
            array (
                'id_eksemplar' => 'EKS028',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 7,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            28 => 
            array (
                'id_eksemplar' => 'EKS029',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 8,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            29 => 
            array (
                'id_eksemplar' => 'EKS030',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 9,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            30 => 
            array (
                'id_eksemplar' => 'EKS031',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 10,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            31 => 
            array (
                'id_eksemplar' => 'EKS032',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 11,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
            32 => 
            array (
                'id_eksemplar' => 'EKS033',
                'ID_JUDUL' => 'JDL004',
                'NO_EKSEMPLAR' => 12,
                'LOKASI_RAK' => 'B-02',
                'KONDISI' => 'baik',
                'STATUS_EKSEMPLAR' => 'tersedia',
            ),
        ));
        
        
    }
}