<?php

// Namespace controller → file ini berada di App\Http\Controllers
namespace App\Http\Controllers;

// Digunakan untuk menangkap data dari request (form)
use Illuminate\Http\Request;

// Controller untuk mengelola data Poli Klinik
class PoliController extends Controller
{
    /**
     * READ
     * Menampilkan daftar data poli
     */
    public function index()
    {
        // Mengambil data poli terbaru, ditampilkan per 10 data (pagination)
        $data['poli'] = \App\Models\Poli::latest()->paginate(10);

        // Judul halaman
        $data['judul'] = 'Data-data Poli';

        // Mengirim data ke view poli_index
        return view('poli_index', $data);
    }

    /**
     * CREATE (FORM)
     * Menampilkan form tambah data poli
     */
    public function create()
    {
        // Membuat object poli kosong (untuk binding form)
        $data['poli'] = new \App\Models\Poli();

        // Judul halaman
        $data['judul'] = 'Tambah Data';

        // Mengambil daftar dokter untuk pilihan di form
        $data['list_dokter'] = \App\Models\Dokter::get();

        // Mengirim data ke view poli_create
        return view('poli_create', $data);
    }

    /**
     * CREATE (PROSES SIMPAN)
     * Menyimpan data poli baru ke database
     */
    public function store(Request $request)
    {
        // Validasi data dari form
        $validasiData = $request->validate([
            'nama'       => 'required|unique:polis', // nama poli harus unik
            'dokter_id'  => 'required',              // poli harus punya dokter
            'biaya'      => 'required|numeric',      // biaya harus angka
            'deskripsi'  => 'required'               // deskripsi wajib diisi
        ]);

        // Membuat object poli baru
        $poli = new \App\Models\Poli();

        // Mengisi field poli dengan data yang sudah divalidasi
        $poli->fill($validasiData);

        // Menyimpan data ke database
        $poli->save();

        // Menampilkan pesan sukses
        flash('Data berhasil disimpan');

        // Kembali ke halaman sebelumnya
        return back();
    }

    /**
     * SHOW
     * (Belum digunakan)
     */
    public function show(string $id)
    {
        //
    }

    /**
     * UPDATE (FORM)
     * Menampilkan form edit data poli
     */
    public function edit(string $id)
    {
        // Mengambil data poli berdasarkan ID
        $data['poli'] = \App\Models\Poli::findOrFail($id);

        // Judul halaman
        $data['judul'] = 'Ubah Data';

        // Mengambil daftar dokter untuk dropdown
        $data['list_dokter'] = \App\Models\Dokter::get();

        // Mengirim data ke view poli_edit
        return view('poli_edit', $data);
    }

    /**
     * UPDATE (PROSES)
     * Mengupdate data poli yang sudah ada
     */
    public function update(Request $request, string $id)
    {
        // Validasi data update
        // unique:polis,nama,$id → nama boleh sama dengan data sendiri
        $validasiData = $request->validate([
            'nama'       => 'required|unique:polis,nama,' . $id . ',id',
            'dokter_id'  => 'required',
            'biaya'      => 'required|numeric',
            'deskripsi'  => 'required'
        ]);

        // Mengambil data poli berdasarkan ID
        $dokter = \App\Models\Poli::findOrFail($id);

        // Mengupdate data poli
        $dokter->fill($validasiData);

        // Menyimpan perubahan ke database
        $dokter->save();

        // Pesan sukses
        flash('Data berhasil diubah');

        // Redirect ke halaman index poli
        return redirect('poli');
    }

    /**
     * DELETE
     * Menghapus data poli
     */
    public function destroy(string $id)
    {
        // Mengambil data poli berdasarkan ID
        $dokter = \App\Models\Poli::findOrFail($id);

        // Menghapus data dari database
        $dokter->delete();

        // Pesan sukses
        flash('Data berhasil dihapus');

        // Kembali ke halaman sebelumnya
        return back();
    }
}
