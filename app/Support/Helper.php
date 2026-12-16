<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class Helper
{
    /** ID berikutnya, mis. next('anggota', 'id_anggota', 'AGT') -> AGT013 */
    public static function next(string $table, string $kolom, string $prefix, int $pad = 3): string
    {
        $mulai = strlen($prefix) + 1;
        $max = DB::table($table)
            ->selectRaw("MAX(CAST(SUBSTRING($kolom, $mulai) AS INTEGER )) AS m")
            ->value('m');

        return $prefix . str_pad((string) (($max ?? 0) + 1), $pad, '0', STR_PAD_LEFT);
    }

    /** Pesan error dari database (termasuk pesan SIGNAL milik trigger) */
    public static function pesan(QueryException $e): string
    {
        return $e->errorInfo[2] ?? $e->getMessage();
    }

    public static function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}
