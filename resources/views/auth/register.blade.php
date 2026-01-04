@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    Registrasi Pasien
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('registrasipasien.store') }}">
                        @csrf

                        {{-- NAMA PASIEN --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Pasien</label>
                            <input type="text" name="nama_pasien" class="form-control" required>
                        </div>

                        {{-- NOMOR HP --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="nomor_hp" class="form-control" required>
                        </div>

                        {{-- PILIH POLI --}}
                        <div class="mb-3">
                            <label class="form-label">Tujuan Poli</label>
                            <select name="poli_id" id="poli_id" class="form-control" required>
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($list_poli as $poli)
                                    <option value="{{ $poli->id }}">
                                        {{ $poli->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DOKTER (OTOMATIS) --}}
                        <div class="mb-3">
                            <label class="form-label">Dokter</label>
                            <input type="text" id="dokter" class="form-control" readonly>
                        </div>

                        {{-- BIAYA (OTOMATIS) --}}
                        <div class="mb-3">
                            <label class="form-label">Biaya</label>
                            <input type="number" id="biaya" class="form-control" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            DAFTAR
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- AJAX --}}
<script>
document.getElementById('poli_id').addEventListener('change', function () {
    let poliId = this.value;

    if (poliId) {
        fetch('/get-dokter-by-poli/' + poliId)
            .then(res => res.json())
            .then(data => {
                document.getElementById('dokter').value = data.dokter;
                document.getElementById('biaya').value = data.biaya;
            });
    } else {
        document.getElementById('dokter').value = '';
        document.getElementById('biaya').value = '';
    }
});
</script>
@endsection
