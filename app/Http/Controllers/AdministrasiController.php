<?php

// Namespace controller → menandakan file ini adalah Controller Laravel
namespace App\Http\Controllers;

// Digunakan untuk menangkap data dari form (POST, PUT, dll)
use Illuminate\Http\Request;

// Memanggil model yang berhubungan dengan administrasi klinik
use App\Models\Administrasi;
use App\Models\Poli;
use App\Models\Dokter;

// Controller untuk mengatur seluruh proses Administrasi Klinik
class AdministrasiController extends Controller
{
    /**
     * READ
     * Menampilkan daftar data administrasi
     */
    public function index()
    {
        // Variabel judul untuk ditampilkan di view
        $judul = 'Data Administrasi';

        // Mengambil semua data administrasi
        // with(['pasien','dokter']) = mengambil relasi pasien & dokter sekaligus
        $administrasis = Administrasi::with(['pasien', 'dokter'])->get();

        // Mengirim data ke view administrasi.index
        return view('administrasi.index', compact('judul', 'administrasis'));
    }

    /**
     * CREATE (FORM)
     * Menampilkan form tambah administrasi
     */
    public function create()
    {
        return view('administrasi.create', [
            // Mengambil semua data poli dari database
            'list_poli'   => Poli::all(),

            // Mengambil semua data dokter dari database
            'list_dokter' => Dokter::all(),
        ]);
    }

    /**
     * CREATE (PROSES SIMPAN)
     * Menyimpan data administrasi baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'nama_administrasi' => 'required|string|max:255',
            'dokter_id'         => 'required|exists:dokters,id',
            'poli_id'           => 'required|exists:polis,id',
            'biaya'             => 'required|numeric',
        ]);

        // Mengambil data poli berdasarkan poli_id
        $poli = Poli::findOrFail($validated['poli_id']);

        // Mengambil data administrasi terakhir
        $last = Administrasi::latest('id')->first();

        // Generate kode administrasi otomatis
        // Jika ada data → ADM0002, ADM0003, dst
        // Jika belum ada → ADM0001
        $kode = $last
            ? 'ADM' . str_pad($last->id + 1, 4, '0', STR_PAD_LEFT)
            : 'ADM0001';

        // Menyimpan data administrasi ke database
        Administrasi::create([
            'kode_administrasi' => $kode,
            'nama_administrasi' => $validated['nama_administrasi'],
            'dokter_id'         => $validated['dokter_id'],
            'poli'              => $poli->nama,
            'biaya'             => $validated['biaya'],
            'tanggal'           => now()->toDateString(),
            'status'            => 'manual', // status input manual
            'pasien_id'         => null,     // pasien manual tidak punya relasi
        ]);

        // Kembali ke halaman index + pesan sukses
        return redirect()
            ->route('administrasi.index')
            ->with('success', 'Data administrasi berhasil ditambahkan');
    }

    /**
     * UPDATE (FORM)
     * Menampilkan halaman edit administrasi
     */
    public function edit(Administrasi $administrasi)
    {
        // Route model binding → otomatis ambil data berdasarkan ID
        return view('administrasi.edit', compact('administrasi'));
    }

    /**
     * UPDATE (PROSES)
     * Mengupdate data administrasi & diagnosis dokter
     */
    public function update(Request $request, Administrasi $administrasi)
    {
        // Validasi data yang diubah
        $validated = $request->validate([
            'nama_administrasi' => 'required|string|max:255',
            'biaya'             => 'required|numeric',

            // Diagnosis boleh kosong (nullable)
            'diagnosis'         => 'nullable|string|max:5000',
        ]);

        // Update data administrasi di database
        $administrasi->update($validated);

        // Redirect ke index dengan pesan sukses
        return redirect()
            ->route('administrasi.index')
            ->with('success', 'Diagnosis dan data administrasi berhasil diupdate');
    }

    /**
     * DELETE
     * Menghapus data administrasi
     */
    public function destroy(Administrasi $administrasi)
    {
        // Menghapus data dari database
        $administrasi->delete();

        // Kembali ke halaman index
        return redirect()
            ->route('administrasi.index')
            ->with('success', 'Data administrasi berhasil dihapus');
    }
}
