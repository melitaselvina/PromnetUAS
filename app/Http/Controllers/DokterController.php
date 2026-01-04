<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // Tambahkan untuk hapus foto lama

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['dokter'] = Dokter::all();
        $data['judul'] = 'Data Dokter';
        return view('dokter_index', $data);
    }

    //---------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['judul'] = 'Tambah Dokter';
        // Tambahkan list poli jika diperlukan
        $data['list_sp'] = ['Umum' => 'Umum', 'Gigi' => 'Gigi', 'Lansia' => 'Lansia'];
        return view('dokter_create', $data);
    }

    //---------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasiData = $request->validate([
            'nama_dokter' => 'required',
            'layanan_poli' => 'required', 
            'password' => 'required|min:6', // Tambahkan min length
            'nomor_hp' => 'required|numeric|unique:dokters,nomor_hp',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:8048'
        ]);

        DB::beginTransaction();
        try {
           
            //  Simpan User Login Dokter
            $user = new User(); 
            $user->name = $validasiData['nama_dokter'];
            // Gunakan nomor_hp sebagai bagian dari email (unique)
            $user->email = $validasiData['nomor_hp'] . '@dokter.com'; 
            $user->password = Hash::make($validasiData['password']);
            $user->role = 'dokter';
            $user->save();

            //  Simpan ke tabel dokter
            $dokter = new Dokter(); 
            
            // Upload Foto
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('public/foto_dokter');
                $dokter->foto = $path;
            } else {
                $dokter->foto = null; 
            }
            
            // Mengisi field-field Dokter
            $dokter->nama_dokter = $request->nama_dokter;
            $dokter->layanan_poli = $request->layanan_poli;
            $dokter->nomor_hp = $request->nomor_hp;
            $dokter->user_id = $user->id; 

            $dokter->save(); 

            DB::commit();
            flash('Data dokter berhasil ditambahkan')->success();
            return redirect('/dokter');
        } catch (\Throwable $e) {
            DB::rollback();
            flash('Ops... Terjadi kesalahan: ' . $e->getMessage())->error();
            return back()->withInput();
        }
    }

    //---------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['dokter'] = Dokter::findOrFail($id);
        $data['judul'] = 'Detail Dokter';
        return view('dokter_show', $data);
    }

    //---------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['dokter'] = Dokter::findOrFail($id);
        $data['list_sp'] = [
            'Umum' => 'Umum',
            'Gigi' => 'Gigi',
            'Lansia' => 'Lansia'
        ];
        return view('dokter_edit', $data);
    }

    //---------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dokter = Dokter::findOrFail($id);

        // Validasi data (UNIQUE harus mengecualikan ID dokter saat ini)
        $validasiData = $request->validate([
            'nama_dokter' => 'required',
            'layanan_poli' => 'required',
            // PENTING: Mengecualikan ID dokter saat ini dari pemeriksaan unique
            'nomor_hp' => 'required|numeric|unique:dokters,nomor_hp,' . $dokter->id, 
            'password' => 'nullable|min:6', // Password boleh kosong saat update
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:8048',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update data dasar Dokter
            $dokter->nama_dokter = $validasiData['nama_dokter'];
            $dokter->layanan_poli = $validasiData['layanan_poli'];
            $dokter->nomor_hp = $validasiData['nomor_hp'];

            // 2. Update Foto
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($dokter->foto) {
                    Storage::delete($dokter->foto);
                }
                $path = $request->file('foto')->store('public/foto_dokter');
                $dokter->foto = $path;
            }

            // 3. Update User Login terkait
            $user = User::findOrFail($dokter->user_id);
            $user->name = $validasiData['nama_dokter'];
            $user->email = $validasiData['nomor_hp'] . '@dokter.com'; // Update email login jika nomor hp berubah
            
            if (!empty($validasiData['password'])) {
                $user->password = Hash::make($validasiData['password']);
            }
            $user->save();

            // 4. Simpan perubahan Dokter
            $dokter->save();

            DB::commit();
            flash('Data dokter berhasil diperbarui')->success();
            return redirect('/dokter');

        } catch (\Throwable $e) {
            DB::rollback();
            flash('Ops... Gagal memperbarui data: ' . $e->getMessage())->error();
            return back()->withInput();
        }
    }

    //---------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dokter = Dokter::findOrFail($id);
        $user_id = $dokter->user_id;
        $foto_path = $dokter->foto; // Ambil path foto

        DB::beginTransaction();
        try {
            // Hapus dokter
            $dokter->delete(); 
            
            // Hapus user terkait
            User::destroy($user_id); 

            // Hapus foto dari storage
            if ($foto_path) {
                Storage::delete($foto_path);
            }
            
            DB::commit();
            flash('Data berhasil dihapus')->success();
            return back();
            
        } catch (\Throwable $e) {
            DB::rollback();
            // Jika dokter memiliki relasi (misal di tabel administrasi), hapus akan gagal.
            flash('Data gagal dihapus. Pastikan Dokter tidak memiliki catatan di Administrasi: ' . $e->getMessage())->error();
            return back();
        }
    }

    //---------------------------------------------------------

    public function laporan()
    {
        //
    }
}