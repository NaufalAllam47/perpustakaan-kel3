<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PembayaranDendaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pembayaran_denda')->delete();
        
        \DB::table('pembayaran_denda')->insert(array (
            0 => 
            array (
                'id_bayar' => 'BYR001',
                'ID_DENDA' => 'DND001',
                'ID_PETUGAS' => 'PTG001',
                'TGL_BAYAR' => '2025-09-18',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            1 => 
            array (
                'id_bayar' => 'BYR002',
                'ID_DENDA' => 'DND002',
                'ID_PETUGAS' => 'PTG002',
                'TGL_BAYAR' => '2025-09-27',
                'JUMLAH_BAYAR' => '5000.00',
            ),
            2 => 
            array (
                'id_bayar' => 'BYR003',
                'ID_DENDA' => 'DND003',
                'ID_PETUGAS' => 'PTG003',
                'TGL_BAYAR' => '2025-10-15',
                'JUMLAH_BAYAR' => '2000.00',
            ),
            3 => 
            array (
                'id_bayar' => 'BYR004',
                'ID_DENDA' => 'DND004',
                'ID_PETUGAS' => 'PTG004',
                'TGL_BAYAR' => '2025-10-30',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            4 => 
            array (
                'id_bayar' => 'BYR005',
                'ID_DENDA' => 'DND005',
                'ID_PETUGAS' => 'PTG005',
                'TGL_BAYAR' => '2025-11-14',
                'JUMLAH_BAYAR' => '4000.00',
            ),
            5 => 
            array (
                'id_bayar' => 'BYR006',
                'ID_DENDA' => 'DND006',
                'ID_PETUGAS' => 'PTG001',
                'TGL_BAYAR' => '2025-11-29',
                'JUMLAH_BAYAR' => '5000.00',
            ),
            6 => 
            array (
                'id_bayar' => 'BYR007',
                'ID_DENDA' => 'DND007',
                'ID_PETUGAS' => 'PTG002',
                'TGL_BAYAR' => '2025-12-12',
                'JUMLAH_BAYAR' => '4000.00',
            ),
            7 => 
            array (
                'id_bayar' => 'BYR008',
                'ID_DENDA' => 'DND008',
                'ID_PETUGAS' => 'PTG003',
                'TGL_BAYAR' => '2025-12-10',
                'JUMLAH_BAYAR' => '2000.00',
            ),
            8 => 
            array (
                'id_bayar' => 'BYR009',
                'ID_DENDA' => 'DND009',
                'ID_PETUGAS' => 'PTG004',
                'TGL_BAYAR' => '2025-12-29',
                'JUMLAH_BAYAR' => '7000.00',
            ),
            9 => 
            array (
                'id_bayar' => 'BYR010',
                'ID_DENDA' => 'DND010',
                'ID_PETUGAS' => 'PTG005',
                'TGL_BAYAR' => '2026-01-23',
                'JUMLAH_BAYAR' => '4000.00',
            ),
            10 => 
            array (
                'id_bayar' => 'BYR011',
                'ID_DENDA' => 'DND011',
                'ID_PETUGAS' => 'PTG001',
                'TGL_BAYAR' => '2026-02-12',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            11 => 
            array (
                'id_bayar' => 'BYR012',
                'ID_DENDA' => 'DND012',
                'ID_PETUGAS' => 'PTG002',
                'TGL_BAYAR' => '2026-03-12',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            12 => 
            array (
                'id_bayar' => 'BYR013',
                'ID_DENDA' => 'DND013',
                'ID_PETUGAS' => 'PTG003',
                'TGL_BAYAR' => '2026-03-30',
                'JUMLAH_BAYAR' => '7000.00',
            ),
            13 => 
            array (
                'id_bayar' => 'BYR014',
                'ID_DENDA' => 'DND014',
                'ID_PETUGAS' => 'PTG004',
                'TGL_BAYAR' => '2026-03-26',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            14 => 
            array (
                'id_bayar' => 'BYR015',
                'ID_DENDA' => 'DND015',
                'ID_PETUGAS' => 'PTG005',
                'TGL_BAYAR' => '2026-04-20',
                'JUMLAH_BAYAR' => '7000.00',
            ),
            15 => 
            array (
                'id_bayar' => 'BYR016',
                'ID_DENDA' => 'DND016',
                'ID_PETUGAS' => 'PTG001',
                'TGL_BAYAR' => '2026-05-14',
                'JUMLAH_BAYAR' => '3000.00',
            ),
            16 => 
            array (
                'id_bayar' => 'BYR017',
                'ID_DENDA' => 'DND017',
                'ID_PETUGAS' => 'PTG002',
                'TGL_BAYAR' => '2026-06-10',
                'JUMLAH_BAYAR' => '2000.00',
            ),
            17 => 
            array (
                'id_bayar' => 'BYR018',
                'ID_DENDA' => 'DND018',
                'ID_PETUGAS' => 'PTG003',
                'TGL_BAYAR' => '2026-08-21',
                'JUMLAH_BAYAR' => '4000.00',
            ),
            18 => 
            array (
                'id_bayar' => 'BYR019',
                'ID_DENDA' => 'DND019',
                'ID_PETUGAS' => 'PTG004',
                'TGL_BAYAR' => '2026-09-18',
                'JUMLAH_BAYAR' => '4000.00',
            ),
            19 => 
            array (
                'id_bayar' => 'BYR020',
                'ID_DENDA' => 'DND020',
                'ID_PETUGAS' => 'PTG005',
                'TGL_BAYAR' => '2026-04-20',
                'JUMLAH_BAYAR' => '7000.00',
            ),
            20 => 
            array (
                'id_bayar' => 'BYR021',
                'ID_DENDA' => 'DND022',
                'ID_PETUGAS' => 'PTG001',
                'TGL_BAYAR' => '2026-12-11',
                'JUMLAH_BAYAR' => '2000.00',
            ),
        ));
        
        
    }
}