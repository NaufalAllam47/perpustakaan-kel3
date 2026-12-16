<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DendaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('denda')->delete();
        
        \DB::table('denda')->insert(array (
            0 => 
            array (
                'id_denda' => 'DND001',
                'ID_DETAIL' => 'DTL002',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            1 => 
            array (
                'id_denda' => 'DND002',
                'ID_DETAIL' => 'DTL003',
                'JUMLAH_HARI_TERLAMBAT' => 5,
                'TOTAL_DENDA' => '5000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            2 => 
            array (
                'id_denda' => 'DND003',
                'ID_DETAIL' => 'DTL004',
                'JUMLAH_HARI_TERLAMBAT' => 2,
                'TOTAL_DENDA' => '2000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            3 => 
            array (
                'id_denda' => 'DND004',
                'ID_DETAIL' => 'DTL006',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            4 => 
            array (
                'id_denda' => 'DND005',
                'ID_DETAIL' => 'DTL007',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            5 => 
            array (
                'id_denda' => 'DND006',
                'ID_DETAIL' => 'DTL009',
                'JUMLAH_HARI_TERLAMBAT' => 5,
                'TOTAL_DENDA' => '5000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            6 => 
            array (
                'id_denda' => 'DND007',
                'ID_DETAIL' => 'DTL010',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            7 => 
            array (
                'id_denda' => 'DND008',
                'ID_DETAIL' => 'DTL011',
                'JUMLAH_HARI_TERLAMBAT' => 2,
                'TOTAL_DENDA' => '2000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            8 => 
            array (
                'id_denda' => 'DND009',
                'ID_DETAIL' => 'DTL012',
                'JUMLAH_HARI_TERLAMBAT' => 7,
                'TOTAL_DENDA' => '7000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            9 => 
            array (
                'id_denda' => 'DND010',
                'ID_DETAIL' => 'DTL013',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            10 => 
            array (
                'id_denda' => 'DND011',
                'ID_DETAIL' => 'DTL014',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            11 => 
            array (
                'id_denda' => 'DND012',
                'ID_DETAIL' => 'DTL016',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            12 => 
            array (
                'id_denda' => 'DND013',
                'ID_DETAIL' => 'DTL017',
                'JUMLAH_HARI_TERLAMBAT' => 7,
                'TOTAL_DENDA' => '7000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            13 => 
            array (
                'id_denda' => 'DND014',
                'ID_DETAIL' => 'DTL018',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            14 => 
            array (
                'id_denda' => 'DND015',
                'ID_DETAIL' => 'DTL019',
                'JUMLAH_HARI_TERLAMBAT' => 7,
                'TOTAL_DENDA' => '7000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            15 => 
            array (
                'id_denda' => 'DND016',
                'ID_DETAIL' => 'DTL020',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            16 => 
            array (
                'id_denda' => 'DND017',
                'ID_DETAIL' => 'DTL022',
                'JUMLAH_HARI_TERLAMBAT' => 2,
                'TOTAL_DENDA' => '2000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            17 => 
            array (
                'id_denda' => 'DND018',
                'ID_DETAIL' => 'DTL024',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            18 => 
            array (
                'id_denda' => 'DND019',
                'ID_DETAIL' => 'DTL025',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            19 => 
            array (
                'id_denda' => 'DND020',
                'ID_DETAIL' => 'DTL031',
                'JUMLAH_HARI_TERLAMBAT' => 7,
                'TOTAL_DENDA' => '7000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            20 => 
            array (
                'id_denda' => 'DND021',
                'ID_DETAIL' => 'DTL027',
                'JUMLAH_HARI_TERLAMBAT' => 3,
                'TOTAL_DENDA' => '3000.00',
                'STATUS_BAYAR' => 'belum',
            ),
            21 => 
            array (
                'id_denda' => 'DND022',
                'ID_DETAIL' => 'DTL032',
                'JUMLAH_HARI_TERLAMBAT' => 2,
                'TOTAL_DENDA' => '2000.00',
                'STATUS_BAYAR' => 'lunas',
            ),
            22 => 
            array (
                'id_denda' => 'DND023',
                'ID_DETAIL' => 'DTL040',
                'JUMLAH_HARI_TERLAMBAT' => 4,
                'TOTAL_DENDA' => '4000.00',
                'STATUS_BAYAR' => 'belum',
            ),
        ));
        
        
    }
}