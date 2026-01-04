@extends('layouts.sbadmin2')
{{-- Menggunakan layout utama sbadmin2 agar tampilan konsisten --}}

@section('content')
{{-- Section content → isi utama halaman --}}

<div class="card">
    {{-- Card sebagai container UI --}}

    <div class="card-header">
        Tambah Administrasi
        {{-- Judul halaman/form --}}
    </div>

    <div class="card-body">
        {{-- Body card berisi form input --}}

        <form action="{{ route('administrasi.store') }}" method="POST">
            {{-- 
                Form dikirim ke route administrasi.store
                Method POST → untuk menyimpan data baru ke database
            --}}
            @csrf
            {{-- Token keamanan Laravel agar form tidak ditolak --}}

            <div class="form-group">
                <label>Nama Administrasi</label>
                {{-- Input nama administrasi (manual) --}}
                <input type="text" name="nama_administrasi" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Dokter</label>
                {{-- Dropdown memilih dokter --}}
                <select name="dokter_id" class="form-control" required>
                    <option value="">-- Pilih Dokter --</option>

                    {{-- Looping data dokter dari controller --}}
                    @foreach ($list_dokter as $dokter)
                        <option value="{{ $dokter->id }}">
                            {{ $dokter->nama_dokter }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tujuan Poli</label>
                {{-- Dropdown memilih poli tujuan --}}
                <select name="poli_id" class="form-control" required>
                    <option value="">-- Pilih Poli --</option>

                    {{-- Looping data poli dari controller --}}
                    @foreach ($list_poli as $poli)
                        <option value="{{ $poli->id }}">
                            {{ $poli->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Biaya</label>
                {{-- Input biaya administrasi --}}
                <input type="number" name="biaya" class="form-control" required>
            </div>

            {{-- Tombol simpan data --}}
            <button type="submit" class="btn btn-primary">SIMPAN</button>

            {{-- Tombol kembali ke halaman index --}}
            <a href="{{ route('administrasi.index') }}" class="btn btn-secondary">
                KEMBALI
            </a>
        </form>
    </div>
</div>
@endsection
