<?php

namespace App\Http\Controllers;

use App\Models\Administrasi;

class LaporanAdmController extends Controller
{
    public function index()
    {
        // AMBIL SEMUA DATA ADMINISTRASI
        $data['adm'] = Administrasi::with(['pasien', 'dokter'])->get();

        // KIRIM KE VIEW LAPORAN
        return view('laporanadm_index', $data);
    }
}
