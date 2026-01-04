<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cari = request('q');
        if ($cari) {
            $data['pasien'] = \App\Models\Pasien::where('nama_pasien', 'like', '%' . $cari . '%')
                ->orWhere('kode_pasien', 'like', '%' . $cari . '%')
                ->paginate(10);
        } else {
            $data['pasien'] = \App\Models\Pasien::latest()->paginate(10);
        }
        $data['judul'] = 'Data-data Pasien';
        return view('pasien_index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['judul'] = 'Tambah Data Pasien';
        return view('pasien_create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasiData = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'nomor_hp' => 'required',
            'alamat' => 'required',
        ]);
        
        // Sisa logika untuk membuat kode pasien dan menyimpan tetap sama
        $kodeQuery = \App\Models\Pasien::orderBy('id', 'desc')->first();
        $kode = 'P0001';
        if ($kodeQuery) {
            // Gunakan id dari data terakhir, atau jika belum ada data, gunakan id 1
            $nextId = $kodeQuery->id + 1;
            $kode = 'P' . sprintf('%04d', $nextId);
        }
        
        $pasien = new \App\Models\Pasien();
        $pasien->kode_pasien = $kode;
        $pasien->fill($validasiData);
        $pasien->save();

        flash('Data berhasil disimpan');
        return redirect('pasien');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * PASTIKAN DEFINISI INI TIDAK BERMASALAH
     */
    public function edit(string $id)
    {
        $data['pasien'] = \App\Models\Pasien::findOrFail($id);
        $data['judul'] = 'Edit Data Pasien'; // KOREKSI JUDUL
        return view('pasien_edit', $data);
    }

    /**
     * Update the specified resource in storage.
     * KOREKSI VALIDASI DI SINI
     */
    public function update(Request $request, string $id)
    {
        $validasiData = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            // 'status' DIHILANGKAN
            'nomor_hp' => 'required',
            'alamat' => 'required', // ALAMAT DITAMBAHKAN
        ]);
        
        $pasien = \App\Models\Pasien::findOrFail($id);
        $pasien->fill($validasiData);
        $pasien->save();

        flash('Data berhasil diubah');
        return redirect('pasien');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pasien = \App\Models\Pasien::findOrFail($id);
        if ($pasien->administrasi->count() >= 1) {
            flash('Data tidak bisa dihapus karena sudah digunakan')->error();
            return back();
        }
        $pasien->delete();
        flash('Data berhasil dihapus');
        return back();
    }

    public function laporan()
    {
        //
    }
}