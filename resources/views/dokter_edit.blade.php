@extends('layouts.sbadmin2')

@section('content')
    <div class="card">
        <div class="card-header">EDIT DOKTER {{ $dokter->nama_dokter }}</div>
        <div class="card-body">
            {{-- Menggunakan route helper lebih baik, tapi path langsung (/dokter/{id}) juga OK --}}
            <form action="/dokter/{{ $dokter->id }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                
                {{-- Nama Dokter --}}
                <div class="form-group mt-1">
                    <label for="nama_dokter">Nama Dokter</label>
                    <input class="form-control" type="text" name="nama_dokter"
                        value="{{ $dokter->nama_dokter ?? old('nama_dokter') }}">
                    <span class="text-danger">{{ $errors->first('nama_dokter') }}</span>
                </div>
                
                {{-- Foto Dokter --}}
                <div class="form-group mt-3">
                    <label for="foto">Foto Dokter</label>
                    <input class="form-control" type="file" name="foto" value="{{ old('foto') }}">
                    <span class="text-danger">{{ $errors->first('foto') }}</span>
                </div>
                @if ($dokter->foto)
                    {{-- Pastikan Storage::url() sudah diakses dengan benar --}}
                    <img src="{{ Storage::url($dokter->foto) }}" width="100px" height="100px" alt="foto dokter">
                @endif
                
                {{-- Poli / Layanan Poli (PERBAIKAN UTAMA DI SINI) --}}
                <div class="form-group mt-3">
                    <label for="layanan_poli">Poli</label>
                    {{-- 🚨 PERBAIKAN 1: name harus LAYANAN_POLI agar sinkron dengan Controller --}}
                    <select name="layanan_poli" class="form-control">
                        {{-- PERBAIKAN 2: Bandingkan dengan $dokter->layanan_poli --}}
                        <option value="Umum" @selected($dokter->layanan_poli == 'Umum' || old('layanan_poli') == 'Umum')> Umum</option>
                        <option value="Gigi" @selected($dokter->layanan_poli == 'Gigi' || old('layanan_poli') == 'Gigi')> Gigi</option>
                        <option value="Lansia" @selected($dokter->layanan_poli == 'Lansia' || old('layanan_poli') == 'Lansia')> Lansia</option>
                    </select>
                    {{-- PERBAIKAN 3: Error span juga harus merujuk ke layanan_poli --}}
                    <span class="text-danger">{{ $errors->first('layanan_poli') }}</span>
                </div>
                
                {{-- Nomor HP --}}
                <div class="form-group mt-3">
                    <label for="nomor_hp">Nomor HP</label>
                    <input class="form-control" type="text" name="nomor_hp"
                        value="{{ $dokter->nomor_hp ?? old('nomor_hp') }}">
                    <span class="text-danger">{{ $errors->first('nomor_hp') }}</span>
                </div>

                {{-- Input password (Opsional: Jika Anda ingin bisa mengganti password di form ini) --}}
                {{-- <div class="form-group mt-3">
                    <label for="password">Password Baru (Kosongkan jika tidak diubah)</label>
                    <input class="form-control" type="password" name="password">
                    <span class="text-danger">{{ $errors->first('password') }}</span>
                </div> --}}
                
                <div class="form-group mt-2">
                    <button type="submit" class="btn btn-primary">UPDATE</button>
                </div>
            </form>
        </div>
    </div>
@endsection