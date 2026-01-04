<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Administrasi;

class RegistrasiPasienController extends Controller
{
    /**
     * FORM REGISTRASI
     */
    public function create()
    {
        $list_poli = Poli::all();
        return view('registrasipasien.create', compact('list_poli'));
    }

    /**
     * SIMPAN REGISTRASI
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien'   => 'required',
            'nomor_hp'      => 'required',
            'jenis_kelamin' => 'required',
            'alamat'        => 'required',
            'keluhan'       => 'required',
            'tanggal'       => 'required|date',
            'poli_id'       => 'required|exists:polis,id',
        ]);

        DB::beginTransaction();

        /* ================= PASIEN ================= */
        $lastPasien = Pasien::orderBy('id', 'desc')->first();
        $kodePasien = $lastPasien
            ? 'P' . sprintf('%04d', $lastPasien->id + 1)
            : 'P0001';

        $pasien = Pasien::create([
            'kode_pasien'   => $kodePasien,
            'nama_pasien'   => $request->nama_pasien,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'nomor_hp'      => $request->nomor_hp,
        ]);

        /* ================= ADMINISTRASI ================= */
        $lastAdm = Administrasi::orderBy('id', 'desc')->first();
        $kodeAdm = $lastAdm
            ? 'ADM' . sprintf('%04d', $lastAdm->id + 1)
            : 'ADM0001';

        $poli = Poli::findOrFail($request->poli_id);

        Administrasi::create([
            'kode_administrasi' => $kodeAdm,
            'nama_administrasi' => $pasien->nama_pasien,
            'pasien_id'         => $pasien->id,
            'poli'              => $poli->nama,
            'dokter_id'         => $poli->dokter_id,
            'tanggal'           => $request->tanggal,
            'keluhan'           => strip_tags($request->keluhan),
            'biaya'             => $poli->biaya,
        ]);

        DB::commit();

        return back()->with(
            'success',
            'Registrasi berhasil. Silakan datang pada tanggal ' . $request->tanggal
        );
    }
}
