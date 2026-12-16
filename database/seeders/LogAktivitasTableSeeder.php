<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LogAktivitasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('log_aktivitas')->delete();
        
        \DB::table('log_aktivitas')->insert(array (
            0 => 
            array (
                'id_log' => 1,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'AGT099',
                'waktu' => '2026-12-11 21:33:58',
                'user_pelaku' => 'root@localhost',
            ),
            1 => 
            array (
                'id_log' => 2,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'AGT099',
                'waktu' => '2026-12-11 21:34:29',
                'user_pelaku' => 'root@localhost',
            ),
            2 => 
            array (
                'id_log' => 3,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'DELETE',
                'id_data' => 'AGT099',
                'waktu' => '2026-12-11 21:34:53',
                'user_pelaku' => 'root@localhost',
            ),
            3 => 
            array (
                'id_log' => 12,
                'nama_tabel' => 'peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'PJM021',
                'waktu' => '2026-12-12 03:42:32',
                'user_pelaku' => 'root@localhost',
            ),
            4 => 
            array (
                'id_log' => 13,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL033',
                'waktu' => '2026-12-12 03:42:32',
                'user_pelaku' => 'root@localhost',
            ),
            5 => 
            array (
                'id_log' => 14,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS001',
                'waktu' => '2026-12-12 03:42:32',
                'user_pelaku' => 'root@localhost',
            ),
            6 => 
            array (
                'id_log' => 15,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL034',
                'waktu' => '2026-12-12 03:42:32',
                'user_pelaku' => 'root@localhost',
            ),
            7 => 
            array (
                'id_log' => 16,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS003',
                'waktu' => '2026-12-12 03:42:32',
                'user_pelaku' => 'root@localhost',
            ),
            8 => 
            array (
                'id_log' => 22,
                'nama_tabel' => 'peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'PJM023',
                'waktu' => '2026-12-12 03:47:23',
                'user_pelaku' => 'root@localhost',
            ),
            9 => 
            array (
                'id_log' => 23,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL037',
                'waktu' => '2026-12-12 03:47:23',
                'user_pelaku' => 'root@localhost',
            ),
            10 => 
            array (
                'id_log' => 24,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS008',
                'waktu' => '2026-12-12 03:47:23',
                'user_pelaku' => 'root@localhost',
            ),
            11 => 
            array (
                'id_log' => 25,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL038',
                'waktu' => '2026-12-12 03:47:23',
                'user_pelaku' => 'root@localhost',
            ),
            12 => 
            array (
                'id_log' => 26,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS010',
                'waktu' => '2026-12-12 03:47:23',
                'user_pelaku' => 'root@localhost',
            ),
            13 => 
            array (
                'id_log' => 29,
                'nama_tabel' => 'pembayaran_denda',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'BYR021',
                'waktu' => '2026-12-12 04:39:58',
                'user_pelaku' => 'root@localhost',
            ),
            14 => 
            array (
                'id_log' => 30,
                'nama_tabel' => 'denda',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'DND022',
                'waktu' => '2026-12-12 04:39:58',
                'user_pelaku' => 'root@localhost',
            ),
            15 => 
            array (
                'id_log' => 31,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'DTL037',
                'waktu' => '2026-12-12 23:30:28',
                'user_pelaku' => 'root@localhost',
            ),
            16 => 
            array (
                'id_log' => 32,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS008',
                'waktu' => '2026-12-12 23:30:28',
                'user_pelaku' => 'root@localhost',
            ),
            17 => 
            array (
                'id_log' => 33,
                'nama_tabel' => 'peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'PJM024',
                'waktu' => '2026-12-12 23:33:05',
                'user_pelaku' => 'root@localhost',
            ),
            18 => 
            array (
                'id_log' => 34,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL039',
                'waktu' => '2026-12-12 23:33:05',
                'user_pelaku' => 'root@localhost',
            ),
            19 => 
            array (
                'id_log' => 35,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS007',
                'waktu' => '2026-12-12 23:33:05',
                'user_pelaku' => 'root@localhost',
            ),
            20 => 
            array (
                'id_log' => 39,
                'nama_tabel' => 'peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'PJM025',
                'waktu' => '2026-12-13 00:19:07',
                'user_pelaku' => 'root@localhost',
            ),
            21 => 
            array (
                'id_log' => 40,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL040',
                'waktu' => '2026-12-13 00:19:07',
                'user_pelaku' => 'root@localhost',
            ),
            22 => 
            array (
                'id_log' => 41,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS013',
                'waktu' => '2026-12-13 00:19:07',
                'user_pelaku' => 'root@localhost',
            ),
            23 => 
            array (
                'id_log' => 42,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'DTL040',
                'waktu' => '2026-12-13 00:37:46',
                'user_pelaku' => 'root@localhost',
            ),
            24 => 
            array (
                'id_log' => 43,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS013',
                'waktu' => '2026-12-13 00:37:46',
                'user_pelaku' => 'root@localhost',
            ),
            25 => 
            array (
                'id_log' => 44,
                'nama_tabel' => 'denda',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DND023',
                'waktu' => '2026-12-13 00:37:46',
                'user_pelaku' => 'root@localhost',
            ),
            26 => 
            array (
                'id_log' => 45,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'DTL039',
                'waktu' => '2026-12-13 00:37:48',
                'user_pelaku' => 'root@localhost',
            ),
            27 => 
            array (
                'id_log' => 46,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS007',
                'waktu' => '2026-12-13 00:37:48',
                'user_pelaku' => 'root@localhost',
            ),
            28 => 
            array (
                'id_log' => 47,
                'nama_tabel' => 'judul_buku',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'JDL013',
                'waktu' => '2026-12-14 20:42:25',
                'user_pelaku' => 'root@localhost',
            ),
            29 => 
            array (
                'id_log' => 48,
                'nama_tabel' => 'judul_buku',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'JDL013',
                'waktu' => '2026-12-14 20:45:34',
                'user_pelaku' => 'root@localhost',
            ),
            30 => 
            array (
                'id_log' => 49,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS21',
                'waktu' => '2026-12-14 20:51:06',
                'user_pelaku' => 'root@localhost',
            ),
            31 => 
            array (
                'id_log' => 50,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS021',
                'waktu' => '2026-12-14 20:51:52',
                'user_pelaku' => 'root@localhost',
            ),
            32 => 
            array (
                'id_log' => 51,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'AGT013',
                'waktu' => '2026-12-14 20:53:13',
                'user_pelaku' => 'root@localhost',
            ),
            33 => 
            array (
                'id_log' => 52,
                'nama_tabel' => 'peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'PJM026',
                'waktu' => '2026-12-14 20:53:47',
                'user_pelaku' => 'root@localhost',
            ),
            34 => 
            array (
                'id_log' => 53,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'DTL041',
                'waktu' => '2026-12-14 20:53:47',
                'user_pelaku' => 'root@localhost',
            ),
            35 => 
            array (
                'id_log' => 54,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS021',
                'waktu' => '2026-12-14 20:53:47',
                'user_pelaku' => 'root@localhost',
            ),
            36 => 
            array (
                'id_log' => 55,
                'nama_tabel' => 'detail_peminjaman',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'DTL041',
                'waktu' => '2026-12-14 20:54:35',
                'user_pelaku' => 'root@localhost',
            ),
            37 => 
            array (
                'id_log' => 56,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'UPDATE',
                'id_data' => 'EKS021',
                'waktu' => '2026-12-14 20:54:35',
                'user_pelaku' => 'root@localhost',
            ),
            38 => 
            array (
                'id_log' => 57,
                'nama_tabel' => 'judul_buku',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'JDL014',
                'waktu' => '2026-12-14 21:52:08',
                'user_pelaku' => 'root@localhost',
            ),
            39 => 
            array (
                'id_log' => 58,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS022',
                'waktu' => '2026-12-14 22:09:54',
                'user_pelaku' => 'root@localhost',
            ),
            40 => 
            array (
                'id_log' => 59,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS023',
                'waktu' => '2026-12-14 22:10:29',
                'user_pelaku' => 'root@localhost',
            ),
            41 => 
            array (
                'id_log' => 60,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS024',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            42 => 
            array (
                'id_log' => 61,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS025',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            43 => 
            array (
                'id_log' => 62,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS026',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            44 => 
            array (
                'id_log' => 63,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS027',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            45 => 
            array (
                'id_log' => 64,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS028',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            46 => 
            array (
                'id_log' => 65,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS029',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            47 => 
            array (
                'id_log' => 66,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS030',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            48 => 
            array (
                'id_log' => 67,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS031',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            49 => 
            array (
                'id_log' => 68,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS032',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            50 => 
            array (
                'id_log' => 69,
                'nama_tabel' => 'eksemplar',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'EKS033',
                'waktu' => '2026-12-14 22:11:01',
                'user_pelaku' => 'root@localhost',
            ),
            51 => 
            array (
                'id_log' => 70,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'AGT014',
                'waktu' => '2026-12-14 22:41:13',
                'user_pelaku' => 'root@localhost',
            ),
            52 => 
            array (
                'id_log' => 71,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'DELETE',
                'id_data' => 'AGT014',
                'waktu' => '2026-12-14 22:41:28',
                'user_pelaku' => 'root@localhost',
            ),
            53 => 
            array (
                'id_log' => 72,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'INSERT',
                'id_data' => 'AGT014',
                'waktu' => '2026-12-14 23:17:30',
                'user_pelaku' => 'root@localhost',
            ),
            54 => 
            array (
                'id_log' => 73,
                'nama_tabel' => 'anggota',
                'jenis_aktivitas' => 'DELETE',
                'id_data' => 'AGT014',
                'waktu' => '2026-12-14 23:17:41',
                'user_pelaku' => 'root@localhost',
            ),
        ));
        
        
    }
}