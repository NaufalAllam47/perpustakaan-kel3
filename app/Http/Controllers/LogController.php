<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function index()
    {
        // Isi tabel log_aktivitas yang diisi oleh 42 trigger log
        $log = DB::table('log_aktivitas')->orderByDesc('id_log')->limit(100)->get();

        return view('log.index', compact('log'));
    }
}
